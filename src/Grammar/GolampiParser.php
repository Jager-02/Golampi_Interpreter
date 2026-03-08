<?php

/*
 * Generated from Golampi.g4 by ANTLR 4.13.1
 */

namespace {
	use Antlr\Antlr4\Runtime\Atn\ATN;
	use Antlr\Antlr4\Runtime\Atn\ATNDeserializer;
	use Antlr\Antlr4\Runtime\Atn\ParserATNSimulator;
	use Antlr\Antlr4\Runtime\Dfa\DFA;
	use Antlr\Antlr4\Runtime\Error\Exceptions\FailedPredicateException;
	use Antlr\Antlr4\Runtime\Error\Exceptions\NoViableAltException;
	use Antlr\Antlr4\Runtime\PredictionContexts\PredictionContextCache;
	use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
	use Antlr\Antlr4\Runtime\RuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\TokenStream;
	use Antlr\Antlr4\Runtime\Vocabulary;
	use Antlr\Antlr4\Runtime\VocabularyImpl;
	use Antlr\Antlr4\Runtime\RuntimeMetaData;
	use Antlr\Antlr4\Runtime\Parser;

	final class GolampiParser extends Parser
	{
		public const KW_VAR = 1, KW_INT = 2, KW_FLOAT = 3, KW_BOOL = 4, KW_STRING = 5, 
               KW_RUNE = 6, KW_PRINT = 7, KW_PRINTLN = 8, KW_IF = 9, KW_ELSE = 10, 
               KW_FOR = 11, KW_BREAK = 12, KW_CONTINUE = 13, KW_FUNC = 14, 
               KW_RETURN = 15, KW_ARRAY = 16, KW_STRUCT = 17, KW_TYPE = 18, 
               KW_CONST = 19, KW_NOW = 20, KW_SUBSTR = 21, KW_TYPEOF = 22, 
               DECL_SHORT = 23, DOT = 24, AMPERSAND = 25, KW_SWITCH = 26, 
               KW_CASE = 27, KW_DEFAULT = 28, ADD_ASSIGN = 29, SUB_ASSIGN = 30, 
               MUL_ASSIGN = 31, DIV_ASSIGN = 32, KW_NIL = 33, INC = 34, 
               DEC = 35, PLUS = 36, MINUS = 37, MUL = 38, DIV = 39, MOD = 40, 
               EQ = 41, NEQ = 42, GT = 43, LT = 44, GTE = 45, LTE = 46, 
               AND = 47, OR = 48, NOT = 49, ASSIGN = 50, LPAREN = 51, RPAREN = 52, 
               LBRACE = 53, RBRACE = 54, COMMA = 55, SEMI = 56, COLON = 57, 
               LBRACKET = 58, RBRACKET = 59, BOOL_LITERAL = 60, INT_LITERAL = 61, 
               FLOAT_LITERAL = 62, STRING_LITERAL = 63, RUNE_LITERAL = 64, 
               ID = 65, WS = 66, COMMENT = 67, BLOCK_COMMENT = 68;

		public const RULE_start = 0, RULE_structField = 1, RULE_instruction = 2, 
               RULE_block = 3, RULE_varDeclaration = 4, RULE_shortDecl = 5, 
               RULE_printStmt = 6, RULE_assignment = 7, RULE_ifStmt = 8, 
               RULE_forStmt = 9, RULE_forInit = 10, RULE_forUpdate = 11, 
               RULE_switchStmt = 12, RULE_caseBlock = 13, RULE_defaultBlock = 14, 
               RULE_transferStmt = 15, RULE_typeList = 16, RULE_funcDeclaration = 17, 
               RULE_params = 18, RULE_param = 19, RULE_call = 20, RULE_returnStmt = 21, 
               RULE_callStmt = 22, RULE_idList = 23, RULE_expressionList = 24, 
               RULE_type = 25, RULE_expression = 26, RULE_atom = 27;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'start', 'structField', 'instruction', 'block', 'varDeclaration', 'shortDecl', 
			'printStmt', 'assignment', 'ifStmt', 'forStmt', 'forInit', 'forUpdate', 
			'switchStmt', 'caseBlock', 'defaultBlock', 'transferStmt', 'typeList', 
			'funcDeclaration', 'params', 'param', 'call', 'returnStmt', 'callStmt', 
			'idList', 'expressionList', 'type', 'expression', 'atom'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, "'var'", null, "'float32'", "'bool'", "'string'", "'rune'", 
		    "'fmt.Print'", "'fmt.Println'", "'if'", "'else'", "'for'", "'break'", 
		    "'continue'", "'func'", "'return'", "'array'", "'struct'", "'type'", 
		    "'const'", "'now'", "'substr'", null, "':='", "'.'", "'&'", "'switch'", 
		    "'case'", "'default'", "'+='", "'-='", "'*='", "'/='", "'nil'", "'++'", 
		    "'--'", "'+'", "'-'", "'*'", "'/'", "'%'", "'=='", "'!='", "'>'", 
		    "'<'", "'>='", "'<='", "'&&'", "'||'", "'!'", "'='", "'('", "')'", 
		    "'{'", "'}'", "','", "';'", "':'", "'['", "']'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, "KW_VAR", "KW_INT", "KW_FLOAT", "KW_BOOL", "KW_STRING", "KW_RUNE", 
		    "KW_PRINT", "KW_PRINTLN", "KW_IF", "KW_ELSE", "KW_FOR", "KW_BREAK", 
		    "KW_CONTINUE", "KW_FUNC", "KW_RETURN", "KW_ARRAY", "KW_STRUCT", "KW_TYPE", 
		    "KW_CONST", "KW_NOW", "KW_SUBSTR", "KW_TYPEOF", "DECL_SHORT", "DOT", 
		    "AMPERSAND", "KW_SWITCH", "KW_CASE", "KW_DEFAULT", "ADD_ASSIGN", "SUB_ASSIGN", 
		    "MUL_ASSIGN", "DIV_ASSIGN", "KW_NIL", "INC", "DEC", "PLUS", "MINUS", 
		    "MUL", "DIV", "MOD", "EQ", "NEQ", "GT", "LT", "GTE", "LTE", "AND", 
		    "OR", "NOT", "ASSIGN", "LPAREN", "RPAREN", "LBRACE", "RBRACE", "COMMA", 
		    "SEMI", "COLON", "LBRACKET", "RBRACKET", "BOOL_LITERAL", "INT_LITERAL", 
		    "FLOAT_LITERAL", "STRING_LITERAL", "RUNE_LITERAL", "ID", "WS", "COMMENT", 
		    "BLOCK_COMMENT"
		];

		private const SERIALIZED_ATN =
			[4, 1, 68, 420, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 2, 15, 7, 15, 2, 16, 7, 16, 2, 17, 7, 17, 2, 18, 7, 18, 2, 19, 
		    7, 19, 2, 20, 7, 20, 2, 21, 7, 21, 2, 22, 7, 22, 2, 23, 7, 23, 2, 
		    24, 7, 24, 2, 25, 7, 25, 2, 26, 7, 26, 2, 27, 7, 27, 1, 0, 4, 0, 58, 
		    8, 0, 11, 0, 12, 0, 59, 1, 0, 1, 0, 1, 1, 1, 1, 1, 1, 3, 1, 67, 8, 
		    1, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 74, 8, 2, 1, 2, 1, 2, 1, 2, 
		    1, 2, 1, 2, 3, 2, 81, 8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 4, 2, 88, 
		    8, 2, 11, 2, 12, 2, 89, 1, 2, 1, 2, 1, 2, 3, 2, 95, 8, 2, 1, 2, 1, 
		    2, 1, 2, 1, 2, 1, 2, 5, 2, 102, 8, 2, 10, 2, 12, 2, 105, 9, 2, 1, 
		    2, 1, 2, 1, 2, 1, 2, 4, 2, 111, 8, 2, 11, 2, 12, 2, 112, 1, 2, 1, 
		    2, 1, 2, 3, 2, 118, 8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 
		    1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 135, 8, 2, 1, 
		    2, 1, 2, 3, 2, 139, 8, 2, 3, 2, 141, 8, 2, 1, 3, 1, 3, 5, 3, 145, 
		    8, 3, 10, 3, 12, 3, 148, 9, 3, 1, 3, 1, 3, 1, 4, 1, 4, 1, 4, 1, 4, 
		    1, 4, 3, 4, 157, 8, 4, 1, 4, 3, 4, 160, 8, 4, 1, 5, 1, 5, 1, 5, 1, 
		    5, 1, 6, 1, 6, 1, 6, 3, 6, 169, 8, 6, 1, 6, 1, 6, 3, 6, 173, 8, 6, 
		    1, 7, 1, 7, 1, 7, 1, 7, 3, 7, 179, 8, 7, 1, 8, 1, 8, 1, 8, 1, 8, 1, 
		    8, 3, 8, 186, 8, 8, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 
		    1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 3, 9, 202, 8, 9, 1, 10, 1, 10, 
		    3, 10, 206, 8, 10, 1, 11, 1, 11, 1, 11, 3, 11, 211, 8, 11, 1, 12, 
		    1, 12, 1, 12, 1, 12, 5, 12, 217, 8, 12, 10, 12, 12, 12, 220, 9, 12, 
		    1, 12, 3, 12, 223, 8, 12, 1, 12, 1, 12, 1, 13, 1, 13, 1, 13, 1, 13, 
		    5, 13, 231, 8, 13, 10, 13, 12, 13, 234, 9, 13, 1, 14, 1, 14, 1, 14, 
		    5, 14, 239, 8, 14, 10, 14, 12, 14, 242, 9, 14, 1, 15, 1, 15, 1, 15, 
		    1, 16, 1, 16, 1, 16, 5, 16, 250, 8, 16, 10, 16, 12, 16, 253, 9, 16, 
		    1, 17, 1, 17, 1, 17, 1, 17, 3, 17, 259, 8, 17, 1, 17, 1, 17, 1, 17, 
		    1, 17, 1, 17, 1, 17, 3, 17, 267, 8, 17, 1, 17, 1, 17, 1, 18, 1, 18, 
		    1, 18, 5, 18, 274, 8, 18, 10, 18, 12, 18, 277, 9, 18, 1, 19, 1, 19, 
		    1, 19, 1, 20, 1, 20, 1, 20, 3, 20, 285, 8, 20, 1, 20, 1, 20, 1, 21, 
		    1, 21, 3, 21, 291, 8, 21, 1, 21, 3, 21, 294, 8, 21, 1, 22, 1, 22, 
		    3, 22, 298, 8, 22, 1, 23, 1, 23, 1, 23, 5, 23, 303, 8, 23, 10, 23, 
		    12, 23, 306, 9, 23, 1, 24, 1, 24, 1, 24, 5, 24, 311, 8, 24, 10, 24, 
		    12, 24, 314, 9, 24, 1, 25, 1, 25, 1, 25, 1, 25, 1, 25, 1, 25, 1, 25, 
		    1, 25, 3, 25, 324, 8, 25, 1, 25, 1, 25, 3, 25, 328, 8, 25, 1, 26, 
		    1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 
		    26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 3, 26, 347, 8, 26, 1, 
		    26, 1, 26, 1, 26, 3, 26, 352, 8, 26, 1, 26, 1, 26, 1, 26, 1, 26, 3, 
		    26, 358, 8, 26, 1, 26, 1, 26, 1, 26, 1, 26, 3, 26, 364, 8, 26, 1, 
		    26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 
		    1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 3, 
		    26, 385, 8, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 
		    26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 
		    1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 5, 
		    26, 413, 8, 26, 10, 26, 12, 26, 416, 9, 26, 1, 27, 1, 27, 1, 27, 0, 
		    1, 52, 28, 0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 
		    30, 32, 34, 36, 38, 40, 42, 44, 46, 48, 50, 52, 54, 0, 9, 1, 0, 34, 
		    35, 1, 0, 7, 8, 2, 0, 29, 32, 50, 50, 1, 0, 12, 13, 1, 0, 38, 40, 
		    1, 0, 36, 37, 1, 0, 43, 46, 1, 0, 41, 42, 2, 0, 33, 33, 60, 65, 476, 
		    0, 57, 1, 0, 0, 0, 2, 63, 1, 0, 0, 0, 4, 140, 1, 0, 0, 0, 6, 142, 
		    1, 0, 0, 0, 8, 151, 1, 0, 0, 0, 10, 161, 1, 0, 0, 0, 12, 165, 1, 0, 
		    0, 0, 14, 174, 1, 0, 0, 0, 16, 180, 1, 0, 0, 0, 18, 201, 1, 0, 0, 
		    0, 20, 205, 1, 0, 0, 0, 22, 210, 1, 0, 0, 0, 24, 212, 1, 0, 0, 0, 
		    26, 226, 1, 0, 0, 0, 28, 235, 1, 0, 0, 0, 30, 243, 1, 0, 0, 0, 32, 
		    246, 1, 0, 0, 0, 34, 254, 1, 0, 0, 0, 36, 270, 1, 0, 0, 0, 38, 278, 
		    1, 0, 0, 0, 40, 281, 1, 0, 0, 0, 42, 288, 1, 0, 0, 0, 44, 295, 1, 
		    0, 0, 0, 46, 299, 1, 0, 0, 0, 48, 307, 1, 0, 0, 0, 50, 327, 1, 0, 
		    0, 0, 52, 384, 1, 0, 0, 0, 54, 417, 1, 0, 0, 0, 56, 58, 3, 4, 2, 0, 
		    57, 56, 1, 0, 0, 0, 58, 59, 1, 0, 0, 0, 59, 57, 1, 0, 0, 0, 59, 60, 
		    1, 0, 0, 0, 60, 61, 1, 0, 0, 0, 61, 62, 5, 0, 0, 1, 62, 1, 1, 0, 0, 
		    0, 63, 64, 5, 65, 0, 0, 64, 66, 3, 50, 25, 0, 65, 67, 5, 56, 0, 0, 
		    66, 65, 1, 0, 0, 0, 66, 67, 1, 0, 0, 0, 67, 3, 1, 0, 0, 0, 68, 141, 
		    3, 8, 4, 0, 69, 141, 3, 14, 7, 0, 70, 71, 5, 65, 0, 0, 71, 73, 7, 
		    0, 0, 0, 72, 74, 5, 56, 0, 0, 73, 72, 1, 0, 0, 0, 73, 74, 1, 0, 0, 
		    0, 74, 141, 1, 0, 0, 0, 75, 76, 5, 38, 0, 0, 76, 77, 3, 52, 26, 0, 
		    77, 78, 5, 50, 0, 0, 78, 80, 3, 52, 26, 0, 79, 81, 5, 56, 0, 0, 80, 
		    79, 1, 0, 0, 0, 80, 81, 1, 0, 0, 0, 81, 141, 1, 0, 0, 0, 82, 87, 5, 
		    65, 0, 0, 83, 84, 5, 58, 0, 0, 84, 85, 3, 52, 26, 0, 85, 86, 5, 59, 
		    0, 0, 86, 88, 1, 0, 0, 0, 87, 83, 1, 0, 0, 0, 88, 89, 1, 0, 0, 0, 
		    89, 87, 1, 0, 0, 0, 89, 90, 1, 0, 0, 0, 90, 91, 1, 0, 0, 0, 91, 92, 
		    5, 50, 0, 0, 92, 94, 3, 52, 26, 0, 93, 95, 5, 56, 0, 0, 94, 93, 1, 
		    0, 0, 0, 94, 95, 1, 0, 0, 0, 95, 141, 1, 0, 0, 0, 96, 97, 5, 18, 0, 
		    0, 97, 98, 5, 65, 0, 0, 98, 99, 5, 17, 0, 0, 99, 103, 5, 53, 0, 0, 
		    100, 102, 3, 2, 1, 0, 101, 100, 1, 0, 0, 0, 102, 105, 1, 0, 0, 0, 
		    103, 101, 1, 0, 0, 0, 103, 104, 1, 0, 0, 0, 104, 106, 1, 0, 0, 0, 
		    105, 103, 1, 0, 0, 0, 106, 141, 5, 54, 0, 0, 107, 110, 5, 65, 0, 0, 
		    108, 109, 5, 24, 0, 0, 109, 111, 5, 65, 0, 0, 110, 108, 1, 0, 0, 0, 
		    111, 112, 1, 0, 0, 0, 112, 110, 1, 0, 0, 0, 112, 113, 1, 0, 0, 0, 
		    113, 114, 1, 0, 0, 0, 114, 115, 5, 50, 0, 0, 115, 117, 3, 52, 26, 
		    0, 116, 118, 5, 56, 0, 0, 117, 116, 1, 0, 0, 0, 117, 118, 1, 0, 0, 
		    0, 118, 141, 1, 0, 0, 0, 119, 141, 3, 12, 6, 0, 120, 141, 3, 16, 8, 
		    0, 121, 141, 3, 24, 12, 0, 122, 141, 3, 18, 9, 0, 123, 141, 3, 30, 
		    15, 0, 124, 141, 3, 34, 17, 0, 125, 141, 3, 42, 21, 0, 126, 141, 3, 
		    44, 22, 0, 127, 141, 3, 6, 3, 0, 128, 129, 5, 19, 0, 0, 129, 130, 
		    5, 65, 0, 0, 130, 131, 3, 50, 25, 0, 131, 132, 5, 50, 0, 0, 132, 134, 
		    3, 52, 26, 0, 133, 135, 5, 56, 0, 0, 134, 133, 1, 0, 0, 0, 134, 135, 
		    1, 0, 0, 0, 135, 141, 1, 0, 0, 0, 136, 138, 3, 10, 5, 0, 137, 139, 
		    5, 56, 0, 0, 138, 137, 1, 0, 0, 0, 138, 139, 1, 0, 0, 0, 139, 141, 
		    1, 0, 0, 0, 140, 68, 1, 0, 0, 0, 140, 69, 1, 0, 0, 0, 140, 70, 1, 
		    0, 0, 0, 140, 75, 1, 0, 0, 0, 140, 82, 1, 0, 0, 0, 140, 96, 1, 0, 
		    0, 0, 140, 107, 1, 0, 0, 0, 140, 119, 1, 0, 0, 0, 140, 120, 1, 0, 
		    0, 0, 140, 121, 1, 0, 0, 0, 140, 122, 1, 0, 0, 0, 140, 123, 1, 0, 
		    0, 0, 140, 124, 1, 0, 0, 0, 140, 125, 1, 0, 0, 0, 140, 126, 1, 0, 
		    0, 0, 140, 127, 1, 0, 0, 0, 140, 128, 1, 0, 0, 0, 140, 136, 1, 0, 
		    0, 0, 141, 5, 1, 0, 0, 0, 142, 146, 5, 53, 0, 0, 143, 145, 3, 4, 2, 
		    0, 144, 143, 1, 0, 0, 0, 145, 148, 1, 0, 0, 0, 146, 144, 1, 0, 0, 
		    0, 146, 147, 1, 0, 0, 0, 147, 149, 1, 0, 0, 0, 148, 146, 1, 0, 0, 
		    0, 149, 150, 5, 54, 0, 0, 150, 7, 1, 0, 0, 0, 151, 152, 5, 1, 0, 0, 
		    152, 153, 3, 46, 23, 0, 153, 156, 3, 50, 25, 0, 154, 155, 5, 50, 0, 
		    0, 155, 157, 3, 48, 24, 0, 156, 154, 1, 0, 0, 0, 156, 157, 1, 0, 0, 
		    0, 157, 159, 1, 0, 0, 0, 158, 160, 5, 56, 0, 0, 159, 158, 1, 0, 0, 
		    0, 159, 160, 1, 0, 0, 0, 160, 9, 1, 0, 0, 0, 161, 162, 3, 46, 23, 
		    0, 162, 163, 5, 23, 0, 0, 163, 164, 3, 48, 24, 0, 164, 11, 1, 0, 0, 
		    0, 165, 166, 7, 1, 0, 0, 166, 168, 5, 51, 0, 0, 167, 169, 3, 48, 24, 
		    0, 168, 167, 1, 0, 0, 0, 168, 169, 1, 0, 0, 0, 169, 170, 1, 0, 0, 
		    0, 170, 172, 5, 52, 0, 0, 171, 173, 5, 56, 0, 0, 172, 171, 1, 0, 0, 
		    0, 172, 173, 1, 0, 0, 0, 173, 13, 1, 0, 0, 0, 174, 175, 5, 65, 0, 
		    0, 175, 176, 7, 2, 0, 0, 176, 178, 3, 52, 26, 0, 177, 179, 5, 56, 
		    0, 0, 178, 177, 1, 0, 0, 0, 178, 179, 1, 0, 0, 0, 179, 15, 1, 0, 0, 
		    0, 180, 181, 5, 9, 0, 0, 181, 182, 3, 52, 26, 0, 182, 185, 3, 6, 3, 
		    0, 183, 184, 5, 10, 0, 0, 184, 186, 3, 6, 3, 0, 185, 183, 1, 0, 0, 
		    0, 185, 186, 1, 0, 0, 0, 186, 17, 1, 0, 0, 0, 187, 188, 5, 11, 0, 
		    0, 188, 202, 3, 6, 3, 0, 189, 190, 5, 11, 0, 0, 190, 191, 3, 52, 26, 
		    0, 191, 192, 3, 6, 3, 0, 192, 202, 1, 0, 0, 0, 193, 194, 5, 11, 0, 
		    0, 194, 195, 3, 20, 10, 0, 195, 196, 5, 56, 0, 0, 196, 197, 3, 52, 
		    26, 0, 197, 198, 5, 56, 0, 0, 198, 199, 3, 22, 11, 0, 199, 200, 3, 
		    6, 3, 0, 200, 202, 1, 0, 0, 0, 201, 187, 1, 0, 0, 0, 201, 189, 1, 
		    0, 0, 0, 201, 193, 1, 0, 0, 0, 202, 19, 1, 0, 0, 0, 203, 206, 3, 14, 
		    7, 0, 204, 206, 3, 10, 5, 0, 205, 203, 1, 0, 0, 0, 205, 204, 1, 0, 
		    0, 0, 206, 21, 1, 0, 0, 0, 207, 211, 3, 14, 7, 0, 208, 209, 5, 65, 
		    0, 0, 209, 211, 7, 0, 0, 0, 210, 207, 1, 0, 0, 0, 210, 208, 1, 0, 
		    0, 0, 211, 23, 1, 0, 0, 0, 212, 213, 5, 26, 0, 0, 213, 214, 3, 52, 
		    26, 0, 214, 218, 5, 53, 0, 0, 215, 217, 3, 26, 13, 0, 216, 215, 1, 
		    0, 0, 0, 217, 220, 1, 0, 0, 0, 218, 216, 1, 0, 0, 0, 218, 219, 1, 
		    0, 0, 0, 219, 222, 1, 0, 0, 0, 220, 218, 1, 0, 0, 0, 221, 223, 3, 
		    28, 14, 0, 222, 221, 1, 0, 0, 0, 222, 223, 1, 0, 0, 0, 223, 224, 1, 
		    0, 0, 0, 224, 225, 5, 54, 0, 0, 225, 25, 1, 0, 0, 0, 226, 227, 5, 
		    27, 0, 0, 227, 228, 3, 52, 26, 0, 228, 232, 5, 57, 0, 0, 229, 231, 
		    3, 4, 2, 0, 230, 229, 1, 0, 0, 0, 231, 234, 1, 0, 0, 0, 232, 230, 
		    1, 0, 0, 0, 232, 233, 1, 0, 0, 0, 233, 27, 1, 0, 0, 0, 234, 232, 1, 
		    0, 0, 0, 235, 236, 5, 28, 0, 0, 236, 240, 5, 57, 0, 0, 237, 239, 3, 
		    4, 2, 0, 238, 237, 1, 0, 0, 0, 239, 242, 1, 0, 0, 0, 240, 238, 1, 
		    0, 0, 0, 240, 241, 1, 0, 0, 0, 241, 29, 1, 0, 0, 0, 242, 240, 1, 0, 
		    0, 0, 243, 244, 7, 3, 0, 0, 244, 245, 5, 56, 0, 0, 245, 31, 1, 0, 
		    0, 0, 246, 251, 3, 50, 25, 0, 247, 248, 5, 55, 0, 0, 248, 250, 3, 
		    50, 25, 0, 249, 247, 1, 0, 0, 0, 250, 253, 1, 0, 0, 0, 251, 249, 1, 
		    0, 0, 0, 251, 252, 1, 0, 0, 0, 252, 33, 1, 0, 0, 0, 253, 251, 1, 0, 
		    0, 0, 254, 255, 5, 14, 0, 0, 255, 256, 5, 65, 0, 0, 256, 258, 5, 51, 
		    0, 0, 257, 259, 3, 36, 18, 0, 258, 257, 1, 0, 0, 0, 258, 259, 1, 0, 
		    0, 0, 259, 260, 1, 0, 0, 0, 260, 266, 5, 52, 0, 0, 261, 267, 3, 50, 
		    25, 0, 262, 263, 5, 51, 0, 0, 263, 264, 3, 32, 16, 0, 264, 265, 5, 
		    52, 0, 0, 265, 267, 1, 0, 0, 0, 266, 261, 1, 0, 0, 0, 266, 262, 1, 
		    0, 0, 0, 266, 267, 1, 0, 0, 0, 267, 268, 1, 0, 0, 0, 268, 269, 3, 
		    6, 3, 0, 269, 35, 1, 0, 0, 0, 270, 275, 3, 38, 19, 0, 271, 272, 5, 
		    55, 0, 0, 272, 274, 3, 38, 19, 0, 273, 271, 1, 0, 0, 0, 274, 277, 
		    1, 0, 0, 0, 275, 273, 1, 0, 0, 0, 275, 276, 1, 0, 0, 0, 276, 37, 1, 
		    0, 0, 0, 277, 275, 1, 0, 0, 0, 278, 279, 5, 65, 0, 0, 279, 280, 3, 
		    50, 25, 0, 280, 39, 1, 0, 0, 0, 281, 282, 5, 65, 0, 0, 282, 284, 5, 
		    51, 0, 0, 283, 285, 3, 48, 24, 0, 284, 283, 1, 0, 0, 0, 284, 285, 
		    1, 0, 0, 0, 285, 286, 1, 0, 0, 0, 286, 287, 5, 52, 0, 0, 287, 41, 
		    1, 0, 0, 0, 288, 290, 5, 15, 0, 0, 289, 291, 3, 48, 24, 0, 290, 289, 
		    1, 0, 0, 0, 290, 291, 1, 0, 0, 0, 291, 293, 1, 0, 0, 0, 292, 294, 
		    5, 56, 0, 0, 293, 292, 1, 0, 0, 0, 293, 294, 1, 0, 0, 0, 294, 43, 
		    1, 0, 0, 0, 295, 297, 3, 40, 20, 0, 296, 298, 5, 56, 0, 0, 297, 296, 
		    1, 0, 0, 0, 297, 298, 1, 0, 0, 0, 298, 45, 1, 0, 0, 0, 299, 304, 5, 
		    65, 0, 0, 300, 301, 5, 55, 0, 0, 301, 303, 5, 65, 0, 0, 302, 300, 
		    1, 0, 0, 0, 303, 306, 1, 0, 0, 0, 304, 302, 1, 0, 0, 0, 304, 305, 
		    1, 0, 0, 0, 305, 47, 1, 0, 0, 0, 306, 304, 1, 0, 0, 0, 307, 312, 3, 
		    52, 26, 0, 308, 309, 5, 55, 0, 0, 309, 311, 3, 52, 26, 0, 310, 308, 
		    1, 0, 0, 0, 311, 314, 1, 0, 0, 0, 312, 310, 1, 0, 0, 0, 312, 313, 
		    1, 0, 0, 0, 313, 49, 1, 0, 0, 0, 314, 312, 1, 0, 0, 0, 315, 328, 5, 
		    2, 0, 0, 316, 328, 5, 3, 0, 0, 317, 328, 5, 4, 0, 0, 318, 328, 5, 
		    5, 0, 0, 319, 328, 5, 6, 0, 0, 320, 328, 5, 65, 0, 0, 321, 323, 5, 
		    58, 0, 0, 322, 324, 3, 52, 26, 0, 323, 322, 1, 0, 0, 0, 323, 324, 
		    1, 0, 0, 0, 324, 325, 1, 0, 0, 0, 325, 326, 5, 59, 0, 0, 326, 328, 
		    3, 50, 25, 0, 327, 315, 1, 0, 0, 0, 327, 316, 1, 0, 0, 0, 327, 317, 
		    1, 0, 0, 0, 327, 318, 1, 0, 0, 0, 327, 319, 1, 0, 0, 0, 327, 320, 
		    1, 0, 0, 0, 327, 321, 1, 0, 0, 0, 328, 51, 1, 0, 0, 0, 329, 330, 6, 
		    26, -1, 0, 330, 331, 5, 25, 0, 0, 331, 385, 3, 52, 26, 19, 332, 333, 
		    5, 38, 0, 0, 333, 385, 3, 52, 26, 18, 334, 335, 5, 37, 0, 0, 335, 
		    385, 3, 52, 26, 17, 336, 337, 5, 49, 0, 0, 337, 385, 3, 52, 26, 16, 
		    338, 339, 5, 51, 0, 0, 339, 340, 3, 52, 26, 0, 340, 341, 5, 52, 0, 
		    0, 341, 385, 1, 0, 0, 0, 342, 385, 3, 40, 20, 0, 343, 344, 5, 65, 
		    0, 0, 344, 346, 5, 53, 0, 0, 345, 347, 3, 48, 24, 0, 346, 345, 1, 
		    0, 0, 0, 346, 347, 1, 0, 0, 0, 347, 348, 1, 0, 0, 0, 348, 385, 5, 
		    54, 0, 0, 349, 351, 5, 58, 0, 0, 350, 352, 3, 52, 26, 0, 351, 350, 
		    1, 0, 0, 0, 351, 352, 1, 0, 0, 0, 352, 353, 1, 0, 0, 0, 353, 354, 
		    5, 59, 0, 0, 354, 355, 3, 50, 25, 0, 355, 357, 5, 53, 0, 0, 356, 358, 
		    3, 48, 24, 0, 357, 356, 1, 0, 0, 0, 357, 358, 1, 0, 0, 0, 358, 359, 
		    1, 0, 0, 0, 359, 360, 5, 54, 0, 0, 360, 385, 1, 0, 0, 0, 361, 363, 
		    5, 53, 0, 0, 362, 364, 3, 48, 24, 0, 363, 362, 1, 0, 0, 0, 363, 364, 
		    1, 0, 0, 0, 364, 365, 1, 0, 0, 0, 365, 385, 5, 54, 0, 0, 366, 367, 
		    5, 20, 0, 0, 367, 368, 5, 51, 0, 0, 368, 385, 5, 52, 0, 0, 369, 370, 
		    5, 21, 0, 0, 370, 371, 5, 51, 0, 0, 371, 372, 3, 52, 26, 0, 372, 373, 
		    5, 55, 0, 0, 373, 374, 3, 52, 26, 0, 374, 375, 5, 55, 0, 0, 375, 376, 
		    3, 52, 26, 0, 376, 377, 5, 52, 0, 0, 377, 385, 1, 0, 0, 0, 378, 379, 
		    5, 22, 0, 0, 379, 380, 5, 51, 0, 0, 380, 381, 3, 52, 26, 0, 381, 382, 
		    5, 52, 0, 0, 382, 385, 1, 0, 0, 0, 383, 385, 3, 54, 27, 0, 384, 329, 
		    1, 0, 0, 0, 384, 332, 1, 0, 0, 0, 384, 334, 1, 0, 0, 0, 384, 336, 
		    1, 0, 0, 0, 384, 338, 1, 0, 0, 0, 384, 342, 1, 0, 0, 0, 384, 343, 
		    1, 0, 0, 0, 384, 349, 1, 0, 0, 0, 384, 361, 1, 0, 0, 0, 384, 366, 
		    1, 0, 0, 0, 384, 369, 1, 0, 0, 0, 384, 378, 1, 0, 0, 0, 384, 383, 
		    1, 0, 0, 0, 385, 414, 1, 0, 0, 0, 386, 387, 10, 15, 0, 0, 387, 388, 
		    7, 4, 0, 0, 388, 413, 3, 52, 26, 16, 389, 390, 10, 14, 0, 0, 390, 
		    391, 7, 5, 0, 0, 391, 413, 3, 52, 26, 15, 392, 393, 10, 13, 0, 0, 
		    393, 394, 7, 6, 0, 0, 394, 413, 3, 52, 26, 14, 395, 396, 10, 12, 0, 
		    0, 396, 397, 7, 7, 0, 0, 397, 413, 3, 52, 26, 13, 398, 399, 10, 11, 
		    0, 0, 399, 400, 5, 47, 0, 0, 400, 413, 3, 52, 26, 12, 401, 402, 10, 
		    10, 0, 0, 402, 403, 5, 48, 0, 0, 403, 413, 3, 52, 26, 11, 404, 405, 
		    10, 21, 0, 0, 405, 406, 5, 58, 0, 0, 406, 407, 3, 52, 26, 0, 407, 
		    408, 5, 59, 0, 0, 408, 413, 1, 0, 0, 0, 409, 410, 10, 20, 0, 0, 410, 
		    411, 5, 24, 0, 0, 411, 413, 5, 65, 0, 0, 412, 386, 1, 0, 0, 0, 412, 
		    389, 1, 0, 0, 0, 412, 392, 1, 0, 0, 0, 412, 395, 1, 0, 0, 0, 412, 
		    398, 1, 0, 0, 0, 412, 401, 1, 0, 0, 0, 412, 404, 1, 0, 0, 0, 412, 
		    409, 1, 0, 0, 0, 413, 416, 1, 0, 0, 0, 414, 412, 1, 0, 0, 0, 414, 
		    415, 1, 0, 0, 0, 415, 53, 1, 0, 0, 0, 416, 414, 1, 0, 0, 0, 417, 418, 
		    7, 8, 0, 0, 418, 55, 1, 0, 0, 0, 45, 59, 66, 73, 80, 89, 94, 103, 
		    112, 117, 134, 138, 140, 146, 156, 159, 168, 172, 178, 185, 201, 205, 
		    210, 218, 222, 232, 240, 251, 258, 266, 275, 284, 290, 293, 297, 304, 
		    312, 323, 327, 346, 351, 357, 363, 384, 412, 414];
		protected static $atn;
		protected static $decisionToDFA;
		protected static $sharedContextCache;

		public function __construct(TokenStream $input)
		{
			parent::__construct($input);

			self::initialize();

			$this->interp = new ParserATNSimulator($this, self::$atn, self::$decisionToDFA, self::$sharedContextCache);
		}

		private static function initialize(): void
		{
			if (self::$atn !== null) {
				return;
			}

			RuntimeMetaData::checkVersion('4.13.1', RuntimeMetaData::VERSION);

			$atn = (new ATNDeserializer())->deserialize(self::SERIALIZED_ATN);

			$decisionToDFA = [];
			for ($i = 0, $count = $atn->getNumberOfDecisions(); $i < $count; $i++) {
				$decisionToDFA[] = new DFA($atn->getDecisionState($i), $i);
			}

			self::$atn = $atn;
			self::$decisionToDFA = $decisionToDFA;
			self::$sharedContextCache = new PredictionContextCache();
		}

		public function getGrammarFileName(): string
		{
			return "Golampi.g4";
		}

		public function getRuleNames(): array
		{
			return self::RULE_NAMES;
		}

		public function getSerializedATN(): array
		{
			return self::SERIALIZED_ATN;
		}

		public function getATN(): ATN
		{
			return self::$atn;
		}

		public function getVocabulary(): Vocabulary
        {
            static $vocabulary;

			return $vocabulary = $vocabulary ?? new VocabularyImpl(self::LITERAL_NAMES, self::SYMBOLIC_NAMES);
        }

		/**
		 * @throws RecognitionException
		 */
		public function start(): Context\StartContext
		{
		    $localContext = new Context\StartContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 0, self::RULE_start);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(57); 
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        do {
		        	$this->setState(56);
		        	$this->instruction();
		        	$this->setState(59); 
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        } while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 9007474200607618) !== 0) || $_la === self::ID);
		        $this->setState(61);
		        $this->match(self::EOF);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function structField(): Context\StructFieldContext
		{
		    $localContext = new Context\StructFieldContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 2, self::RULE_structField);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(63);
		        $this->match(self::ID);
		        $this->setState(64);
		        $this->type();
		        $this->setState(66);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(65);
		        	$this->match(self::SEMI);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function instruction(): Context\InstructionContext
		{
		    $localContext = new Context\InstructionContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 4, self::RULE_instruction);

		    try {
		        $this->setState(140);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 11, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\VarDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(68);
		        	    $this->varDeclaration();
		        	break;

		        	case 2:
		        	    $localContext = new Context\AssignInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(69);
		        	    $this->assignment();
		        	break;

		        	case 3:
		        	    $localContext = new Context\IncDecInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(70);
		        	    $this->match(self::ID);
		        	    $this->setState(71);

		        	    $_la = $this->input->LA(1);

		        	    if (!($_la === self::INC || $_la === self::DEC)) {
		        	    $this->errorHandler->recoverInline($this);
		        	    } else {
		        	    	if ($this->input->LA(1) === Token::EOF) {
		        	    	    $this->matchedEOF = true;
		        	        }

		        	    	$this->errorHandler->reportMatch($this);
		        	    	$this->consume();
		        	    }
		        	    $this->setState(73);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(72);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 4:
		        	    $localContext = new Context\AssignPointerInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(75);
		        	    $this->match(self::MUL);
		        	    $this->setState(76);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(77);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(78);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(80);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(79);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 5:
		        	    $localContext = new Context\AssignArrayInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(82);
		        	    $this->match(self::ID);
		        	    $this->setState(87); 
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    do {
		        	    	$this->setState(83);
		        	    	$this->match(self::LBRACKET);
		        	    	$this->setState(84);
		        	    	$localContext->expression = $this->recursiveExpression(0);
		        	    	$localContext->indexes[] = $localContext->expression;
		        	    	$this->setState(85);
		        	    	$this->match(self::RBRACKET);
		        	    	$this->setState(89); 
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    } while ($_la === self::LBRACKET);
		        	    $this->setState(91);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(92);
		        	    $localContext->val = $this->recursiveExpression(0);
		        	    $this->setState(94);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(93);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 6:
		        	    $localContext = new Context\StructDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(96);
		        	    $this->match(self::KW_TYPE);
		        	    $this->setState(97);
		        	    $this->match(self::ID);
		        	    $this->setState(98);
		        	    $this->match(self::KW_STRUCT);
		        	    $this->setState(99);
		        	    $this->match(self::LBRACE);
		        	    $this->setState(103);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while ($_la === self::ID) {
		        	    	$this->setState(100);
		        	    	$this->structField();
		        	    	$this->setState(105);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(106);
		        	    $this->match(self::RBRACE);
		        	break;

		        	case 7:
		        	    $localContext = new Context\AssignStructInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(107);
		        	    $this->match(self::ID);
		        	    $this->setState(110); 
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    do {
		        	    	$this->setState(108);
		        	    	$this->match(self::DOT);
		        	    	$this->setState(109);
		        	    	$this->match(self::ID);
		        	    	$this->setState(112); 
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    } while ($_la === self::DOT);
		        	    $this->setState(114);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(115);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(117);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(116);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 8:
		        	    $localContext = new Context\PrintInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(119);
		        	    $this->printStmt();
		        	break;

		        	case 9:
		        	    $localContext = new Context\IfInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 9);
		        	    $this->setState(120);
		        	    $this->ifStmt();
		        	break;

		        	case 10:
		        	    $localContext = new Context\SwitchInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 10);
		        	    $this->setState(121);
		        	    $this->switchStmt();
		        	break;

		        	case 11:
		        	    $localContext = new Context\ForInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 11);
		        	    $this->setState(122);
		        	    $this->forStmt();
		        	break;

		        	case 12:
		        	    $localContext = new Context\TransferInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 12);
		        	    $this->setState(123);
		        	    $this->transferStmt();
		        	break;

		        	case 13:
		        	    $localContext = new Context\FuncDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 13);
		        	    $this->setState(124);
		        	    $this->funcDeclaration();
		        	break;

		        	case 14:
		        	    $localContext = new Context\ReturnInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 14);
		        	    $this->setState(125);
		        	    $this->returnStmt();
		        	break;

		        	case 15:
		        	    $localContext = new Context\CallInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 15);
		        	    $this->setState(126);
		        	    $this->callStmt();
		        	break;

		        	case 16:
		        	    $localContext = new Context\BlockInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 16);
		        	    $this->setState(127);
		        	    $this->block();
		        	break;

		        	case 17:
		        	    $localContext = new Context\ConstDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 17);
		        	    $this->setState(128);
		        	    $this->match(self::KW_CONST);
		        	    $this->setState(129);
		        	    $this->match(self::ID);
		        	    $this->setState(130);
		        	    $this->type();
		        	    $this->setState(131);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(132);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(134);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(133);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 18:
		        	    $localContext = new Context\ShortDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 18);
		        	    $this->setState(136);
		        	    $this->shortDecl();
		        	    $this->setState(138);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(137);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function block(): Context\BlockContext
		{
		    $localContext = new Context\BlockContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 6, self::RULE_block);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(142);
		        $this->match(self::LBRACE);
		        $this->setState(146);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 9007474200607618) !== 0) || $_la === self::ID) {
		        	$this->setState(143);
		        	$this->instruction();
		        	$this->setState(148);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(149);
		        $this->match(self::RBRACE);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function varDeclaration(): Context\VarDeclarationContext
		{
		    $localContext = new Context\VarDeclarationContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 8, self::RULE_varDeclaration);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(151);
		        $this->match(self::KW_VAR);
		        $this->setState(152);
		        $this->idList();
		        $this->setState(153);
		        $this->type();
		        $this->setState(156);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ASSIGN) {
		        	$this->setState(154);
		        	$this->match(self::ASSIGN);
		        	$this->setState(155);
		        	$this->expressionList();
		        }
		        $this->setState(159);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(158);
		        	$this->match(self::SEMI);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function shortDecl(): Context\ShortDeclContext
		{
		    $localContext = new Context\ShortDeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 10, self::RULE_shortDecl);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(161);
		        $this->idList();
		        $this->setState(162);
		        $this->match(self::DECL_SHORT);
		        $this->setState(163);
		        $this->expressionList();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function printStmt(): Context\PrintStmtContext
		{
		    $localContext = new Context\PrintStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 12, self::RULE_printStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(165);

		        $_la = $this->input->LA(1);

		        if (!($_la === self::KW_PRINT || $_la === self::KW_PRINTLN)) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		        $this->setState(166);
		        $this->match(self::LPAREN);
		        $this->setState(168);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
		        	$this->setState(167);
		        	$this->expressionList();
		        }
		        $this->setState(170);
		        $this->match(self::RPAREN);
		        $this->setState(172);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(171);
		        	$this->match(self::SEMI);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function assignment(): Context\AssignmentContext
		{
		    $localContext = new Context\AssignmentContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 14, self::RULE_assignment);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(174);
		        $this->match(self::ID);
		        $this->setState(175);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 1125907959906304) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		        $this->setState(176);
		        $this->recursiveExpression(0);
		        $this->setState(178);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 17, $this->ctx)) {
		            case 1:
		        	    $this->setState(177);
		        	    $this->match(self::SEMI);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function ifStmt(): Context\IfStmtContext
		{
		    $localContext = new Context\IfStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 16, self::RULE_ifStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(180);
		        $this->match(self::KW_IF);
		        $this->setState(181);
		        $this->recursiveExpression(0);
		        $this->setState(182);
		        $this->block();
		        $this->setState(185);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::KW_ELSE) {
		        	$this->setState(183);
		        	$this->match(self::KW_ELSE);
		        	$this->setState(184);
		        	$this->block();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forStmt(): Context\ForStmtContext
		{
		    $localContext = new Context\ForStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 18, self::RULE_forStmt);

		    try {
		        $this->setState(201);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 19, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ForInfiniteContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(187);
		        	    $this->match(self::KW_FOR);
		        	    $this->setState(188);
		        	    $this->block();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ForWhileContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(189);
		        	    $this->match(self::KW_FOR);
		        	    $this->setState(190);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(191);
		        	    $this->block();
		        	break;

		        	case 3:
		        	    $localContext = new Context\ForClassicContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(193);
		        	    $this->match(self::KW_FOR);
		        	    $this->setState(194);
		        	    $localContext->init = $this->forInit();
		        	    $this->setState(195);
		        	    $this->match(self::SEMI);
		        	    $this->setState(196);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(197);
		        	    $this->match(self::SEMI);
		        	    $this->setState(198);
		        	    $localContext->update = $this->forUpdate();
		        	    $this->setState(199);
		        	    $this->block();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forInit(): Context\ForInitContext
		{
		    $localContext = new Context\ForInitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 20, self::RULE_forInit);

		    try {
		        $this->setState(205);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 20, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(203);
		        	    $this->assignment();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(204);
		        	    $this->shortDecl();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forUpdate(): Context\ForUpdateContext
		{
		    $localContext = new Context\ForUpdateContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 22, self::RULE_forUpdate);

		    try {
		        $this->setState(210);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 21, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(207);
		        	    $this->assignment();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(208);
		        	    $this->match(self::ID);
		        	    $this->setState(209);

		        	    $_la = $this->input->LA(1);

		        	    if (!($_la === self::INC || $_la === self::DEC)) {
		        	    $this->errorHandler->recoverInline($this);
		        	    } else {
		        	    	if ($this->input->LA(1) === Token::EOF) {
		        	    	    $this->matchedEOF = true;
		        	        }

		        	    	$this->errorHandler->reportMatch($this);
		        	    	$this->consume();
		        	    }
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function switchStmt(): Context\SwitchStmtContext
		{
		    $localContext = new Context\SwitchStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 24, self::RULE_switchStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(212);
		        $this->match(self::KW_SWITCH);
		        $this->setState(213);
		        $this->recursiveExpression(0);
		        $this->setState(214);
		        $this->match(self::LBRACE);
		        $this->setState(218);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::KW_CASE) {
		        	$this->setState(215);
		        	$this->caseBlock();
		        	$this->setState(220);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(222);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::KW_DEFAULT) {
		        	$this->setState(221);
		        	$this->defaultBlock();
		        }
		        $this->setState(224);
		        $this->match(self::RBRACE);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function caseBlock(): Context\CaseBlockContext
		{
		    $localContext = new Context\CaseBlockContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 26, self::RULE_caseBlock);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(226);
		        $this->match(self::KW_CASE);
		        $this->setState(227);
		        $this->recursiveExpression(0);
		        $this->setState(228);
		        $this->match(self::COLON);
		        $this->setState(232);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 9007474200607618) !== 0) || $_la === self::ID) {
		        	$this->setState(229);
		        	$this->instruction();
		        	$this->setState(234);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function defaultBlock(): Context\DefaultBlockContext
		{
		    $localContext = new Context\DefaultBlockContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 28, self::RULE_defaultBlock);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(235);
		        $this->match(self::KW_DEFAULT);
		        $this->setState(236);
		        $this->match(self::COLON);
		        $this->setState(240);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 9007474200607618) !== 0) || $_la === self::ID) {
		        	$this->setState(237);
		        	$this->instruction();
		        	$this->setState(242);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function transferStmt(): Context\TransferStmtContext
		{
		    $localContext = new Context\TransferStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 30, self::RULE_transferStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(243);

		        $_la = $this->input->LA(1);

		        if (!($_la === self::KW_BREAK || $_la === self::KW_CONTINUE)) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		        $this->setState(244);
		        $this->match(self::SEMI);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function typeList(): Context\TypeListContext
		{
		    $localContext = new Context\TypeListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 32, self::RULE_typeList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(246);
		        $this->type();
		        $this->setState(251);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(247);
		        	$this->match(self::COMMA);
		        	$this->setState(248);
		        	$this->type();
		        	$this->setState(253);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function funcDeclaration(): Context\FuncDeclarationContext
		{
		    $localContext = new Context\FuncDeclarationContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 34, self::RULE_funcDeclaration);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(254);
		        $this->match(self::KW_FUNC);
		        $this->setState(255);
		        $this->match(self::ID);
		        $this->setState(256);
		        $this->match(self::LPAREN);
		        $this->setState(258);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ID) {
		        	$this->setState(257);
		        	$this->params();
		        }
		        $this->setState(260);
		        $this->match(self::RPAREN);
		        $this->setState(266);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::KW_INT:
		            case self::KW_FLOAT:
		            case self::KW_BOOL:
		            case self::KW_STRING:
		            case self::KW_RUNE:
		            case self::LBRACKET:
		            case self::ID:
		            	$this->setState(261);
		            	$this->type();
		            	break;

		            case self::LPAREN:
		            	$this->setState(262);
		            	$this->match(self::LPAREN);
		            	$this->setState(263);
		            	$this->typeList();
		            	$this->setState(264);
		            	$this->match(self::RPAREN);
		            	break;

		            case self::LBRACE:
		            	break;

		        default:
		        	break;
		        }
		        $this->setState(268);
		        $this->block();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function params(): Context\ParamsContext
		{
		    $localContext = new Context\ParamsContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 36, self::RULE_params);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(270);
		        $this->param();
		        $this->setState(275);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(271);
		        	$this->match(self::COMMA);
		        	$this->setState(272);
		        	$this->param();
		        	$this->setState(277);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function param(): Context\ParamContext
		{
		    $localContext = new Context\ParamContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 38, self::RULE_param);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(278);
		        $this->match(self::ID);
		        $this->setState(279);
		        $this->type();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function call(): Context\CallContext
		{
		    $localContext = new Context\CallContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 40, self::RULE_call);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(281);
		        $this->match(self::ID);
		        $this->setState(282);
		        $this->match(self::LPAREN);
		        $this->setState(284);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
		        	$this->setState(283);
		        	$this->expressionList();
		        }
		        $this->setState(286);
		        $this->match(self::RPAREN);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function returnStmt(): Context\ReturnStmtContext
		{
		    $localContext = new Context\ReturnStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 42, self::RULE_returnStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(288);
		        $this->match(self::KW_RETURN);
		        $this->setState(290);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx)) {
		            case 1:
		        	    $this->setState(289);
		        	    $this->expressionList();
		        	break;
		        }
		        $this->setState(293);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(292);
		        	$this->match(self::SEMI);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function callStmt(): Context\CallStmtContext
		{
		    $localContext = new Context\CallStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 44, self::RULE_callStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(295);
		        $this->call();
		        $this->setState(297);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(296);
		        	$this->match(self::SEMI);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function idList(): Context\IdListContext
		{
		    $localContext = new Context\IdListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 46, self::RULE_idList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(299);
		        $this->match(self::ID);
		        $this->setState(304);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(300);
		        	$this->match(self::COMMA);
		        	$this->setState(301);
		        	$this->match(self::ID);
		        	$this->setState(306);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expressionList(): Context\ExpressionListContext
		{
		    $localContext = new Context\ExpressionListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 48, self::RULE_expressionList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(307);
		        $this->recursiveExpression(0);
		        $this->setState(312);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(308);
		        	$this->match(self::COMMA);
		        	$this->setState(309);
		        	$this->recursiveExpression(0);
		        	$this->setState(314);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function type(): Context\TypeContext
		{
		    $localContext = new Context\TypeContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 50, self::RULE_type);

		    try {
		        $this->setState(327);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::KW_INT:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(315);
		            	$this->match(self::KW_INT);
		            	break;

		            case self::KW_FLOAT:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(316);
		            	$this->match(self::KW_FLOAT);
		            	break;

		            case self::KW_BOOL:
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(317);
		            	$this->match(self::KW_BOOL);
		            	break;

		            case self::KW_STRING:
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(318);
		            	$this->match(self::KW_STRING);
		            	break;

		            case self::KW_RUNE:
		            	$this->enterOuterAlt($localContext, 5);
		            	$this->setState(319);
		            	$this->match(self::KW_RUNE);
		            	break;

		            case self::ID:
		            	$this->enterOuterAlt($localContext, 6);
		            	$this->setState(320);
		            	$this->match(self::ID);
		            	break;

		            case self::LBRACKET:
		            	$this->enterOuterAlt($localContext, 7);
		            	$this->setState(321);
		            	$this->match(self::LBRACKET);
		            	$this->setState(323);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
		            		$this->setState(322);
		            		$this->recursiveExpression(0);
		            	}
		            	$this->setState(325);
		            	$this->match(self::RBRACKET);
		            	$this->setState(326);
		            	$this->type();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expression(): Context\ExpressionContext
		{
			return $this->recursiveExpression(0);
		}

		/**
		 * @throws RecognitionException
		 */
		private function recursiveExpression(int $precedence): Context\ExpressionContext
		{
			$parentContext = $this->ctx;
			$parentState = $this->getState();
			$localContext = new Context\ExpressionContext($this->ctx, $parentState);
			$previousContext = $localContext;
			$startState = 52;
			$this->enterRecursionRule($localContext, 52, self::RULE_expression, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(384);
				$this->errorHandler->sync($this);

				switch ($this->getInterpreter()->adaptivePredict($this->input, 42, $this->ctx)) {
					case 1:
					    $localContext = new Context\AddressOfExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;

					    $this->setState(330);
					    $this->match(self::AMPERSAND);
					    $this->setState(331);
					    $this->recursiveExpression(19);
					break;

					case 2:
					    $localContext = new Context\DereferenceExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(332);
					    $this->match(self::MUL);
					    $this->setState(333);
					    $this->recursiveExpression(18);
					break;

					case 3:
					    $localContext = new Context\ExprUnaryContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(334);
					    $this->match(self::MINUS);
					    $this->setState(335);
					    $this->recursiveExpression(17);
					break;

					case 4:
					    $localContext = new Context\ExprUnaryContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(336);
					    $this->match(self::NOT);
					    $this->setState(337);
					    $this->recursiveExpression(16);
					break;

					case 5:
					    $localContext = new Context\ExprParenContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(338);
					    $this->match(self::LPAREN);
					    $this->setState(339);
					    $this->recursiveExpression(0);
					    $this->setState(340);
					    $this->match(self::RPAREN);
					break;

					case 6:
					    $localContext = new Context\CallExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(342);
					    $this->call();
					break;

					case 7:
					    $localContext = new Context\InstantiateStructExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(343);
					    $this->match(self::ID);
					    $this->setState(344);
					    $this->match(self::LBRACE);
					    $this->setState(346);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
					    	$this->setState(345);
					    	$this->expressionList();
					    }
					    $this->setState(348);
					    $this->match(self::RBRACE);
					break;

					case 8:
					    $localContext = new Context\ArrayLiteralExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(349);
					    $this->match(self::LBRACKET);
					    $this->setState(351);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
					    	$this->setState(350);
					    	$this->recursiveExpression(0);
					    }
					    $this->setState(353);
					    $this->match(self::RBRACKET);
					    $this->setState(354);
					    $this->type();
					    $this->setState(355);
					    $this->match(self::LBRACE);
					    $this->setState(357);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
					    	$this->setState(356);
					    	$this->expressionList();
					    }
					    $this->setState(359);
					    $this->match(self::RBRACE);
					break;

					case 9:
					    $localContext = new Context\ImplicitArrayLiteralExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(361);
					    $this->match(self::LBRACE);
					    $this->setState(363);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 69555385147431) !== 0)) {
					    	$this->setState(362);
					    	$this->expressionList();
					    }
					    $this->setState(365);
					    $this->match(self::RBRACE);
					break;

					case 10:
					    $localContext = new Context\BuiltinNowExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(366);
					    $this->match(self::KW_NOW);
					    $this->setState(367);
					    $this->match(self::LPAREN);
					    $this->setState(368);
					    $this->match(self::RPAREN);
					break;

					case 11:
					    $localContext = new Context\BuiltinSubstrExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(369);
					    $this->match(self::KW_SUBSTR);
					    $this->setState(370);
					    $this->match(self::LPAREN);
					    $this->setState(371);
					    $this->recursiveExpression(0);
					    $this->setState(372);
					    $this->match(self::COMMA);
					    $this->setState(373);
					    $this->recursiveExpression(0);
					    $this->setState(374);
					    $this->match(self::COMMA);
					    $this->setState(375);
					    $this->recursiveExpression(0);
					    $this->setState(376);
					    $this->match(self::RPAREN);
					break;

					case 12:
					    $localContext = new Context\BuiltinTypeofExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(378);
					    $this->match(self::KW_TYPEOF);
					    $this->setState(379);
					    $this->match(self::LPAREN);
					    $this->setState(380);
					    $this->recursiveExpression(0);
					    $this->setState(381);
					    $this->match(self::RPAREN);
					break;

					case 13:
					    $localContext = new Context\ExprAtomContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(383);
					    $this->atom();
					break;
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(414);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 44, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(412);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 43, $this->ctx)) {
							case 1:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(386);

							    if (!($this->precpred($this->ctx, 15))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 15)");
							    }
							    $this->setState(387);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 1924145348608) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(388);
							    $this->recursiveExpression(16);
							break;

							case 2:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(389);

							    if (!($this->precpred($this->ctx, 14))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 14)");
							    }
							    $this->setState(390);

							    $_la = $this->input->LA(1);

							    if (!($_la === self::PLUS || $_la === self::MINUS)) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(391);
							    $this->recursiveExpression(15);
							break;

							case 3:
							    $localContext = new Context\ExprRelationalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(392);

							    if (!($this->precpred($this->ctx, 13))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 13)");
							    }
							    $this->setState(393);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 131941395333120) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(394);
							    $this->recursiveExpression(14);
							break;

							case 4:
							    $localContext = new Context\ExprRelationalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(395);

							    if (!($this->precpred($this->ctx, 12))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 12)");
							    }
							    $this->setState(396);

							    $_la = $this->input->LA(1);

							    if (!($_la === self::EQ || $_la === self::NEQ)) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(397);
							    $this->recursiveExpression(13);
							break;

							case 5:
							    $localContext = new Context\ExprLogicalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(398);

							    if (!($this->precpred($this->ctx, 11))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 11)");
							    }
							    $this->setState(399);
							    $this->match(self::AND);
							    $this->setState(400);
							    $this->recursiveExpression(12);
							break;

							case 6:
							    $localContext = new Context\ExprLogicalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(401);

							    if (!($this->precpred($this->ctx, 10))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 10)");
							    }
							    $this->setState(402);
							    $this->match(self::OR);
							    $this->setState(403);
							    $this->recursiveExpression(11);
							break;

							case 7:
							    $localContext = new Context\AccessArrayExprContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(404);

							    if (!($this->precpred($this->ctx, 21))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 21)");
							    }
							    $this->setState(405);
							    $this->match(self::LBRACKET);
							    $this->setState(406);
							    $this->recursiveExpression(0);
							    $this->setState(407);
							    $this->match(self::RBRACKET);
							break;

							case 8:
							    $localContext = new Context\AccessStructExprContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(409);

							    if (!($this->precpred($this->ctx, 20))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 20)");
							    }
							    $this->setState(410);
							    $this->match(self::DOT);
							    $this->setState(411);
							    $this->match(self::ID);
							break;
						} 
					}

					$this->setState(416);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 44, $this->ctx);
				}
			} catch (RecognitionException $exception) {
				$localContext->exception = $exception;
				$this->errorHandler->reportError($this, $exception);
				$this->errorHandler->recover($this, $exception);
			} finally {
				$this->unrollRecursionContexts($parentContext);
			}

			return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function atom(): Context\AtomContext
		{
		    $localContext = new Context\AtomContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 54, self::RULE_atom);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(417);

		        $_la = $this->input->LA(1);

		        if (!((((($_la - 33)) & ~0x3f) === 0 && ((1 << ($_la - 33)) & 8455716865) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		public function sempred(?RuleContext $localContext, int $ruleIndex, int $predicateIndex): bool
		{
			switch ($ruleIndex) {
					case 26:
						return $this->sempredExpression($localContext, $predicateIndex);

				default:
					return true;
				}
		}

		private function sempredExpression(?Context\ExpressionContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 0:
			        return $this->precpred($this->ctx, 15);

			    case 1:
			        return $this->precpred($this->ctx, 14);

			    case 2:
			        return $this->precpred($this->ctx, 13);

			    case 3:
			        return $this->precpred($this->ctx, 12);

			    case 4:
			        return $this->precpred($this->ctx, 11);

			    case 5:
			        return $this->precpred($this->ctx, 10);

			    case 6:
			        return $this->precpred($this->ctx, 21);

			    case 7:
			        return $this->precpred($this->ctx, 20);
			}

			return true;
		}
	}
}

namespace Context {
	use Antlr\Antlr4\Runtime\ParserRuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;
	use Antlr\Antlr4\Runtime\Tree\TerminalNode;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeListener;
	use GolampiParser;
	use GolampiVisitor;

	class StartContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_start;
	    }

	    public function EOF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::EOF, 0);
	    }

	    /**
	     * @return array<InstructionContext>|InstructionContext|null
	     */
	    public function instruction(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstructionContext::class);
	    	}

	        return $this->getTypedRuleContext(InstructionContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStart($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class StructFieldContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_structField;
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStructField($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class InstructionContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_instruction;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class AssignPointerInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function MUL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MUL, 0);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssignPointerInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PrintInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function printStmt(): ?PrintStmtContext
	    {
	    	return $this->getTypedRuleContext(PrintStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrintInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SwitchInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function switchStmt(): ?SwitchStmtContext
	    {
	    	return $this->getTypedRuleContext(SwitchStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function forStmt(): ?ForStmtContext
	    {
	    	return $this->getTypedRuleContext(ForStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IncDecInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function INC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INC, 0);
	    }

	    public function DEC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DEC, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIncDecInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class CallInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function callStmt(): ?CallStmtContext
	    {
	    	return $this->getTypedRuleContext(CallStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCallInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AssignArrayInstContext extends InstructionContext
	{
		/**
		 * @var ExpressionContext|null $expression
		 */
		public $expression;

		/**
		 * @var ExpressionContext|null $val
		 */
		public $val;

		/**
		 * @var array<ExpressionContext>|null $indexes
		 */
		public $indexes;

		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function LBRACKET(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::LBRACKET);
	    	}

	        return $this->getToken(GolampiParser::LBRACKET, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function RBRACKET(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::RBRACKET);
	    	}

	        return $this->getToken(GolampiParser::RBRACKET, $index);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssignArrayInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IfInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ifStmt(): ?IfStmtContext
	    {
	    	return $this->getTypedRuleContext(IfStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class TransferInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function transferStmt(): ?TransferStmtContext
	    {
	    	return $this->getTypedRuleContext(TransferStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTransferInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ConstDeclInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_CONST(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_CONST, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitConstDeclInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ReturnInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function returnStmt(): ?ReturnStmtContext
	    {
	    	return $this->getTypedRuleContext(ReturnStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AssignStructInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function DOT(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::DOT);
	    	}

	        return $this->getToken(GolampiParser::DOT, $index);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssignStructInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AssignInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function assignment(): ?AssignmentContext
	    {
	    	return $this->getTypedRuleContext(AssignmentContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssignInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class VarDeclInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function varDeclaration(): ?VarDeclarationContext
	    {
	    	return $this->getTypedRuleContext(VarDeclarationContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitVarDeclInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class FuncDeclInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function funcDeclaration(): ?FuncDeclarationContext
	    {
	    	return $this->getTypedRuleContext(FuncDeclarationContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncDeclInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ShortDeclInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function shortDecl(): ?ShortDeclContext
	    {
	    	return $this->getTypedRuleContext(ShortDeclContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitShortDeclInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StructDeclInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_TYPE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_TYPE, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function KW_STRUCT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_STRUCT, 0);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    /**
	     * @return array<StructFieldContext>|StructFieldContext|null
	     */
	    public function structField(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StructFieldContext::class);
	    	}

	        return $this->getTypedRuleContext(StructFieldContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStructDeclInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BlockInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBlockInst($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class BlockContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_block;
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    /**
	     * @return array<InstructionContext>|InstructionContext|null
	     */
	    public function instruction(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstructionContext::class);
	    	}

	        return $this->getTypedRuleContext(InstructionContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBlock($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class VarDeclarationContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_varDeclaration;
	    }

	    public function KW_VAR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_VAR, 0);
	    }

	    public function idList(): ?IdListContext
	    {
	    	return $this->getTypedRuleContext(IdListContext::class, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitVarDeclaration($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ShortDeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_shortDecl;
	    }

	    public function idList(): ?IdListContext
	    {
	    	return $this->getTypedRuleContext(IdListContext::class, 0);
	    }

	    public function DECL_SHORT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DECL_SHORT, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitShortDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class PrintStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_printStmt;
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

	    public function KW_PRINT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_PRINT, 0);
	    }

	    public function KW_PRINTLN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_PRINTLN, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrintStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AssignmentContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_assignment;
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function ADD_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ADD_ASSIGN, 0);
	    }

	    public function SUB_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SUB_ASSIGN, 0);
	    }

	    public function MUL_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MUL_ASSIGN, 0);
	    }

	    public function DIV_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DIV_ASSIGN, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssignment($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IfStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_ifStmt;
	    }

	    public function KW_IF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_IF, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    /**
	     * @return array<BlockContext>|BlockContext|null
	     */
	    public function block(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(BlockContext::class);
	    	}

	        return $this->getTypedRuleContext(BlockContext::class, $index);
	    }

	    public function KW_ELSE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_ELSE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forStmt;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ForWhileContext extends ForStmtContext
	{
		public function __construct(ForStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_FOR, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForWhile($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForClassicContext extends ForStmtContext
	{
		/**
		 * @var ForInitContext|null $init
		 */
		public $init;

		/**
		 * @var ForUpdateContext|null $update
		 */
		public $update;

		public function __construct(ForStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_FOR, 0);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function SEMI(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::SEMI);
	    	}

	        return $this->getToken(GolampiParser::SEMI, $index);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

	    public function forInit(): ?ForInitContext
	    {
	    	return $this->getTypedRuleContext(ForInitContext::class, 0);
	    }

	    public function forUpdate(): ?ForUpdateContext
	    {
	    	return $this->getTypedRuleContext(ForUpdateContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForClassic($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForInfiniteContext extends ForStmtContext
	{
		public function __construct(ForStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_FOR, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInfinite($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForInitContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forInit;
	    }

	    public function assignment(): ?AssignmentContext
	    {
	    	return $this->getTypedRuleContext(AssignmentContext::class, 0);
	    }

	    public function shortDecl(): ?ShortDeclContext
	    {
	    	return $this->getTypedRuleContext(ShortDeclContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInit($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForUpdateContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forUpdate;
	    }

	    public function assignment(): ?AssignmentContext
	    {
	    	return $this->getTypedRuleContext(AssignmentContext::class, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function INC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INC, 0);
	    }

	    public function DEC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DEC, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForUpdate($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class SwitchStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_switchStmt;
	    }

	    public function KW_SWITCH(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_SWITCH, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    /**
	     * @return array<CaseBlockContext>|CaseBlockContext|null
	     */
	    public function caseBlock(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(CaseBlockContext::class);
	    	}

	        return $this->getTypedRuleContext(CaseBlockContext::class, $index);
	    }

	    public function defaultBlock(): ?DefaultBlockContext
	    {
	    	return $this->getTypedRuleContext(DefaultBlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CaseBlockContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_caseBlock;
	    }

	    public function KW_CASE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_CASE, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function COLON(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::COLON, 0);
	    }

	    /**
	     * @return array<InstructionContext>|InstructionContext|null
	     */
	    public function instruction(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstructionContext::class);
	    	}

	        return $this->getTypedRuleContext(InstructionContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCaseBlock($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class DefaultBlockContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_defaultBlock;
	    }

	    public function KW_DEFAULT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_DEFAULT, 0);
	    }

	    public function COLON(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::COLON, 0);
	    }

	    /**
	     * @return array<InstructionContext>|InstructionContext|null
	     */
	    public function instruction(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(InstructionContext::class);
	    	}

	        return $this->getTypedRuleContext(InstructionContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitDefaultBlock($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TransferStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_transferStmt;
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

	    public function KW_BREAK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_BREAK, 0);
	    }

	    public function KW_CONTINUE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_CONTINUE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTransferStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TypeListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_typeList;
	    }

	    /**
	     * @return array<TypeContext>|TypeContext|null
	     */
	    public function type(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(TypeContext::class);
	    	}

	        return $this->getTypedRuleContext(TypeContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTypeList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class FuncDeclarationContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_funcDeclaration;
	    }

	    public function KW_FUNC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_FUNC, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function LPAREN(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::LPAREN);
	    	}

	        return $this->getToken(GolampiParser::LPAREN, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function RPAREN(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::RPAREN);
	    	}

	        return $this->getToken(GolampiParser::RPAREN, $index);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

	    public function params(): ?ParamsContext
	    {
	    	return $this->getTypedRuleContext(ParamsContext::class, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function typeList(): ?TypeListContext
	    {
	    	return $this->getTypedRuleContext(TypeListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncDeclaration($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamsContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_params;
	    }

	    /**
	     * @return array<ParamContext>|ParamContext|null
	     */
	    public function param(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ParamContext::class);
	    	}

	        return $this->getTypedRuleContext(ParamContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParams($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_param;
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParam($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CallContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_call;
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCall($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ReturnStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_returnStmt;
	    }

	    public function KW_RETURN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_RETURN, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CallStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_callStmt;
	    }

	    public function call(): ?CallContext
	    {
	    	return $this->getTypedRuleContext(CallContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCallStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IdListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_idList;
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIdList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExpressionListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expressionList;
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExpressionList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TypeContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_type;
	    }

	    public function KW_INT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_INT, 0);
	    }

	    public function KW_FLOAT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_FLOAT, 0);
	    }

	    public function KW_BOOL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_BOOL, 0);
	    }

	    public function KW_STRING(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_STRING, 0);
	    }

	    public function KW_RUNE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_RUNE, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function LBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACKET, 0);
	    }

	    public function RBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACKET, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitType($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExpressionContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expression;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ExprParenContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprParen($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AccessStructExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function DOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DOT, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAccessStructExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprAtomContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function atom(): ?AtomContext
	    {
	    	return $this->getTypedRuleContext(AtomContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprAtom($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BuiltinNowExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_NOW(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_NOW, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBuiltinNowExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprArithmeticContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    public function MUL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MUL, 0);
	    }

	    public function DIV(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DIV, 0);
	    }

	    public function MOD(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MOD, 0);
	    }

	    public function PLUS(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::PLUS, 0);
	    }

	    public function MINUS(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MINUS, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprArithmetic($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class InstantiateStructExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInstantiateStructExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprRelationalContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    public function GT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::GT, 0);
	    }

	    public function LT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LT, 0);
	    }

	    public function GTE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::GTE, 0);
	    }

	    public function LTE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LTE, 0);
	    }

	    public function EQ(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::EQ, 0);
	    }

	    public function NEQ(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NEQ, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprRelational($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class DereferenceExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function MUL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MUL, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitDereferenceExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BuiltinTypeofExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_TYPEOF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_TYPEOF, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBuiltinTypeofExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprLogicalContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    public function AND(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::AND, 0);
	    }

	    public function OR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::OR, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprLogical($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AddressOfExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function AMPERSAND(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::AMPERSAND, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAddressOfExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ArrayLiteralExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACKET, 0);
	    }

	    public function RBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACKET, 0);
	    }

	    public function type(): ?TypeContext
	    {
	    	return $this->getTypedRuleContext(TypeContext::class, 0);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayLiteralExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExprUnaryContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function MINUS(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MINUS, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function NOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NOT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprUnary($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ImplicitArrayLiteralExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitImplicitArrayLiteralExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AccessArrayExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    public function LBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACKET, 0);
	    }

	    public function RBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACKET, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAccessArrayExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class CallExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function call(): ?CallContext
	    {
	    	return $this->getTypedRuleContext(CallContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCallExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BuiltinSubstrExprContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function KW_SUBSTR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_SUBSTR, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    /**
	     * @return array<ExpressionContext>|ExpressionContext|null
	     */
	    public function expression(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExpressionContext::class);
	    	}

	        return $this->getTypedRuleContext(ExpressionContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBuiltinSubstrExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AtomContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_atom;
	    }

	    public function INT_LITERAL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INT_LITERAL, 0);
	    }

	    public function FLOAT_LITERAL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FLOAT_LITERAL, 0);
	    }

	    public function STRING_LITERAL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STRING_LITERAL, 0);
	    }

	    public function BOOL_LITERAL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BOOL_LITERAL, 0);
	    }

	    public function RUNE_LITERAL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RUNE_LITERAL, 0);
	    }

	    public function KW_NIL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_NIL, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAtom($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 
}