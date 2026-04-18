<?php

/*
 * Generated from Golampi.g4 by ANTLR 4.13.1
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
	 * Visit a parse tree produced by {@see GolampiParser::structField()}.
	 *
	 * @param Context\StructFieldContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStructField(Context\StructFieldContext $context);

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
	 * Visit a parse tree produced by the `IncDecInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\IncDecInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIncDecInst(Context\IncDecInstContext $context);

	/**
	 * Visit a parse tree produced by the `AssignPointerInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\AssignPointerInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignPointerInst(Context\AssignPointerInstContext $context);

	/**
	 * Visit a parse tree produced by the `AssignArrayInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\AssignArrayInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignArrayInst(Context\AssignArrayInstContext $context);

	/**
	 * Visit a parse tree produced by the `StructDeclInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\StructDeclInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStructDeclInst(Context\StructDeclInstContext $context);

	/**
	 * Visit a parse tree produced by the `AssignStructInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\AssignStructInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignStructInst(Context\AssignStructInstContext $context);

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
	 * Visit a parse tree produced by the `SwitchInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\SwitchInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchInst(Context\SwitchInstContext $context);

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
	 * Visit a parse tree produced by the `FuncDeclInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\FuncDeclInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFuncDeclInst(Context\FuncDeclInstContext $context);

	/**
	 * Visit a parse tree produced by the `ReturnInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\ReturnInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnInst(Context\ReturnInstContext $context);

	/**
	 * Visit a parse tree produced by the `CallInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\CallInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCallInst(Context\CallInstContext $context);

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
	 * Visit a parse tree produced by the `ConstDeclInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\ConstDeclInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConstDeclInst(Context\ConstDeclInstContext $context);

	/**
	 * Visit a parse tree produced by the `ShortDeclInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\ShortDeclInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitShortDeclInst(Context\ShortDeclInstContext $context);

	/**
	 * Visit a parse tree produced by the `repeatInst` labeled alternative
	 * in {@see GolampiParser::instruction()}.
	 *
	 * @param Context\RepeatInstContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRepeatInst(Context\RepeatInstContext $context);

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
	 * Visit a parse tree produced by {@see GolampiParser::shortDecl()}.
	 *
	 * @param Context\ShortDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitShortDecl(Context\ShortDeclContext $context);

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
	 * Visit a parse tree produced by the `ForInfinite` labeled alternative
	 * in {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForInfiniteContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInfinite(Context\ForInfiniteContext $context);

	/**
	 * Visit a parse tree produced by the `ForWhile` labeled alternative
	 * in {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForWhileContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForWhile(Context\ForWhileContext $context);

	/**
	 * Visit a parse tree produced by the `ForClassic` labeled alternative
	 * in {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForClassicContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForClassic(Context\ForClassicContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::repeatStmt()}.
	 *
	 * @param Context\RepeatStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRepeatStmt(Context\RepeatStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forInit()}.
	 *
	 * @param Context\ForInitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInit(Context\ForInitContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forUpdate()}.
	 *
	 * @param Context\ForUpdateContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForUpdate(Context\ForUpdateContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::switchStmt()}.
	 *
	 * @param Context\SwitchStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchStmt(Context\SwitchStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::caseBlock()}.
	 *
	 * @param Context\CaseBlockContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCaseBlock(Context\CaseBlockContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::defaultBlock()}.
	 *
	 * @param Context\DefaultBlockContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDefaultBlock(Context\DefaultBlockContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::transferStmt()}.
	 *
	 * @param Context\TransferStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTransferStmt(Context\TransferStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::typeList()}.
	 *
	 * @param Context\TypeListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypeList(Context\TypeListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::funcDeclaration()}.
	 *
	 * @param Context\FuncDeclarationContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFuncDeclaration(Context\FuncDeclarationContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::params()}.
	 *
	 * @param Context\ParamsContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParams(Context\ParamsContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::param()}.
	 *
	 * @param Context\ParamContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParam(Context\ParamContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::call()}.
	 *
	 * @param Context\CallContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCall(Context\CallContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::returnStmt()}.
	 *
	 * @param Context\ReturnStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnStmt(Context\ReturnStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::callStmt()}.
	 *
	 * @param Context\CallStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCallStmt(Context\CallStmtContext $context);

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
	 * Visit a parse tree produced by the `AccessStructExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\AccessStructExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAccessStructExpr(Context\AccessStructExprContext $context);

	/**
	 * Visit a parse tree produced by the `ExprRangeIn` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExprRangeInContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprRangeIn(Context\ExprRangeInContext $context);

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
	 * Visit a parse tree produced by the `BuiltinNowExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\BuiltinNowExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBuiltinNowExpr(Context\BuiltinNowExprContext $context);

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
	 * Visit a parse tree produced by the `InstantiateStructExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\InstantiateStructExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitInstantiateStructExpr(Context\InstantiateStructExprContext $context);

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
	 * Visit a parse tree produced by the `DereferenceExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\DereferenceExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDereferenceExpr(Context\DereferenceExprContext $context);

	/**
	 * Visit a parse tree produced by the `BuiltinTypeofExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\BuiltinTypeofExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBuiltinTypeofExpr(Context\BuiltinTypeofExprContext $context);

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
	 * Visit a parse tree produced by the `AddressOfExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\AddressOfExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAddressOfExpr(Context\AddressOfExprContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayLiteralExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ArrayLiteralExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLiteralExpr(Context\ArrayLiteralExprContext $context);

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
	 * Visit a parse tree produced by the `ImplicitArrayLiteralExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ImplicitArrayLiteralExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitImplicitArrayLiteralExpr(Context\ImplicitArrayLiteralExprContext $context);

	/**
	 * Visit a parse tree produced by the `ExpreRangeNotIn` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ExpreRangeNotInContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExpreRangeNotIn(Context\ExpreRangeNotInContext $context);

	/**
	 * Visit a parse tree produced by the `AccessArrayExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\AccessArrayExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAccessArrayExpr(Context\AccessArrayExprContext $context);

	/**
	 * Visit a parse tree produced by the `CallExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\CallExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCallExpr(Context\CallExprContext $context);

	/**
	 * Visit a parse tree produced by the `BuiltinSubstrExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\BuiltinSubstrExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBuiltinSubstrExpr(Context\BuiltinSubstrExprContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::atom()}.
	 *
	 * @param Context\AtomContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAtom(Context\AtomContext $context);
}