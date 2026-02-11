<?php

/*
 * Generated from src/Grammar/Golampi.g4 by ANTLR 4.13.1
 */

use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;

/**
 * This interface defines a complete generic visitor for a parse tree produced by {@see GolampiParser}.
 */
interface GolampiVisitor extends ParseTreeVisitor
{
	/**
	 * Visit a parse tree produced by {@see GolampiParser::start()}.
	 *
	 * @param Context\StartContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStart(Context\StartContext $context);

	/**
	 * Visit a parse tree produced by the `VarDeclInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\VarDeclInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitVarDeclInst(Context\VarDeclInstContext $context);

	/**
	 * Visit a parse tree produced by the `AssignInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\AssignInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignInst(Context\AssignInstContext $context);

	/**
	 * Visit a parse tree produced by the `PrintInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\PrintInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrintInst(Context\PrintInstContext $context);

	/**
	 * Visit a parse tree produced by the `IfInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\IfInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfInst(Context\IfInstContext $context);

	/**
	 * Visit a parse tree produced by the `ForInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\ForInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInst(Context\ForInstContext $context);

	/**
	 * Visit a parse tree produced by the `TransferInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\TransferInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTransferInst(Context\TransferInstContext $context);

	/**
	 * Visit a parse tree produced by the `BlockInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\BlockInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBlockInst(Context\BlockInstContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::block()}.
	 *
	 * @param Context\BlockContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBlock(Context\BlockContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::varDeclaration()}.
	 *
	 * @param Context\VarDeclarationContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitVarDeclaration(Context\VarDeclarationContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::printStmt()}.
	 *
	 * @param Context\PrintStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrintStmt(Context\PrintStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::assignment()}.
	 *
	 * @param Context\AssignmentContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignment(Context\AssignmentContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::ifStmt()}.
	 *
	 * @param Context\IfStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfStmt(Context\IfStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForStmt(Context\ForStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::transferStmt()}.
	 *
	 * @param Context\TransferStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTransferStmt(Context\TransferStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::idList()}.
	 *
	 * @param Context\IdListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIdList(Context\IdListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::expressionList()}.
	 *
	 * @param Context\ExpressionListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExpressionList(Context\ExpressionListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::type()}.
	 *
	 * @param Context\TypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitType(Context\TypeContext $context);

	/**
	 * Visit a parse tree produced by the `ExprParen` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprParenContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprParen(Context\ExprParenContext $context);

	/**
	 * Visit a parse tree produced by the `ExprLogical` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprLogicalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprLogical(Context\ExprLogicalContext $context);

	/**
	 * Visit a parse tree produced by the `ExprAtom` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprAtomContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprAtom(Context\ExprAtomContext $context);

	/**
	 * Visit a parse tree produced by the `ExprUnary` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprUnaryContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprUnary(Context\ExprUnaryContext $context);

	/**
	 * Visit a parse tree produced by the `ExprArithmetic` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprArithmeticContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprArithmetic(Context\ExprArithmeticContext $context);

	/**
	 * Visit a parse tree produced by the `ExprRelational` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprRelationalContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprRelational(Context\ExprRelationalContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::atom()}.
	 *
	 * @param Context\AtomContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAtom(Context\AtomContext $context);
}