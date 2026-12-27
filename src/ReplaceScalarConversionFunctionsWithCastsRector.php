<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\ReplaceScalarConversionFunctionsWithCasts;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ArrayDimFetch;
use PhpParser\Node\Expr\BinaryOp;
use PhpParser\Node\Expr\CallLike;
use PhpParser\Node\Expr\Cast;
use PhpParser\Node\Expr\Cast\Bool_;
use PhpParser\Node\Expr\Cast\Double;
use PhpParser\Node\Expr\Cast\Int_;
use PhpParser\Node\Expr\Cast\String_;
use PhpParser\Node\Expr\ClassConstFetch;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\NullsafePropertyFetch;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Expr\UnaryMinus;
use PhpParser\Node\Expr\UnaryPlus;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Token;
use PHPStan\Reflection\ReflectionProvider;
use Rector\NodeTypeResolver\Node\AttributeKey;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;

/**
 * Replaces a call of PHP's intval(), floatval(), doubleval(), strval() or boolval() with one argument by
 * the cast that does the same.
 */
final class ReplaceScalarConversionFunctionsWithCastsRector extends AbstractRector implements DocumentedRuleInterface
{
    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
    ) {
    }

    #[Override]
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Replace intval(), floatval(), doubleval(), strval() and boolval() with casts', [
            new CodeSample(
                <<<'CODE_SAMPLE'
                    function pence(string $pounds): int
                    {
                        return intval(floatval($pounds) * 100);
                    }
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    function pence(string $pounds): int
                    {
                        return (int) ((float) $pounds * 100);
                    }
                    CODE_SAMPLE,
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [FuncCall::class];
    }

    /**
     * @param FuncCall $node
     */
    #[Override]
    public function refactor(Node $node): ?Node
    {
        $argument = $node->args[0] ?? null;

        if (
            !$node->name instanceof Name
            || count($node->args) !== 1
            || !$argument instanceof Arg
            || $argument->unpack
            || ($argument->name !== null && $argument->name->toString() !== 'value')
            || $this->commentsIn($node) !== $this->commentsIn($argument->value)
        ) {
            return null;
        }

        $name = strtolower($this->reflectionProvider->resolveFunctionName($node->name, ScopeFetcher::fetch($node)) ?? '');
        $cast = match ($name) {
            'intval' => new Int_($argument->value),
            // Without its kind, php-parser prints the cast as (double)
            'floatval', 'doubleval' => new Double($argument->value, ['kind' => Double::KIND_FLOAT]),
            'strval' => new String_($argument->value),
            'boolval' => new Bool_($argument->value),
            default => null,
        };

        // Rector prints a binary operation in a new cast with the parentheses it needs, and no other expression
        if ($cast !== null && !$argument->value instanceof BinaryOp && !self::bindsAsTightlyAsACast($argument->value)) {
            $argument->value->setAttribute(AttributeKey::WRAPPED_IN_PARENTHESES, true);
        }

        return $cast;
    }

    /**
     * Whether a cast written before $value, with no parentheses between them, casts the whole of it and
     * nothing after it. An expression this doesn't know gets parentheses, which are never wrong.
     */
    private static function bindsAsTightlyAsACast(Expr $value): bool
    {
        return match (true) {
            $value instanceof Cast,
            $value instanceof UnaryMinus,
            $value instanceof UnaryPlus => self::bindsAsTightlyAsACast($value->expr),
            $value instanceof Variable,
            $value instanceof ArrayDimFetch,
            $value instanceof PropertyFetch,
            $value instanceof NullsafePropertyFetch,
            $value instanceof StaticPropertyFetch,
            $value instanceof ConstFetch,
            $value instanceof ClassConstFetch,
            $value instanceof CallLike,
            $value instanceof Array_,
            $value instanceof Scalar => true,
            default => false,
        };
    }

    /**
     * The number of comments in the code of $node, which a call has more of than its argument's value when
     * one is beside the value, where the cast would drop it
     */
    private function commentsIn(Expr $node): int
    {
        // Without $node's last token, which is never a comment
        $tokens = array_slice($this->getFile()->getOldTokens(), $node->getStartTokenPos(), $node->getEndTokenPos() - $node->getStartTokenPos());

        return count(array_filter($tokens, static fn (Token $token): bool => $token->is([T_COMMENT, T_DOC_COMMENT])));
    }
}
