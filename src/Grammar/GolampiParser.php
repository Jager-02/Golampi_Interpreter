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
               KW_REPEAT = 23, DECL_SHORT = 24, DOTDOT = 25, DOT = 26, AMPERSAND = 27, 
               KW_SWITCH = 28, KW_CASE = 29, KW_DEFAULT = 30, ADD_ASSIGN = 31, 
               SUB_ASSIGN = 32, MUL_ASSIGN = 33, DIV_ASSIGN = 34, KW_NIL = 35, 
               KW_IN = 36, KW_NOT = 37, INC = 38, DEC = 39, PLUS = 40, MINUS = 41, 
               MUL = 42, DIV = 43, MOD = 44, EQ = 45, NEQ = 46, GT = 47, 
               LT = 48, GTE = 49, LTE = 50, AND = 51, OR = 52, NOT = 53, 
               ASSIGN = 54, LPAREN = 55, RPAREN = 56, LBRACE = 57, RBRACE = 58, 
               COMMA = 59, SEMI = 60, COLON = 61, LBRACKET = 62, RBRACKET = 63, 
               BOOL_LITERAL = 64, INT_LITERAL = 65, FLOAT_LITERAL = 66, 
               STRING_LITERAL = 67, RUNE_LITERAL = 68, ID = 69, WS = 70, 
               COMMENT = 71, BLOCK_COMMENT = 72;

		public const RULE_start = 0, RULE_structField = 1, RULE_instruction = 2, 
               RULE_block = 3, RULE_varDeclaration = 4, RULE_shortDecl = 5, 
               RULE_printStmt = 6, RULE_assignment = 7, RULE_ifStmt = 8, 
               RULE_forStmt = 9, RULE_repeatStmt = 10, RULE_forInit = 11, 
               RULE_forUpdate = 12, RULE_switchStmt = 13, RULE_caseBlock = 14, 
               RULE_defaultBlock = 15, RULE_transferStmt = 16, RULE_typeList = 17, 
               RULE_funcDeclaration = 18, RULE_params = 19, RULE_param = 20, 
               RULE_call = 21, RULE_returnStmt = 22, RULE_callStmt = 23, 
               RULE_idList = 24, RULE_expressionList = 25, RULE_type = 26, 
               RULE_expression = 27, RULE_atom = 28;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'start', 'structField', 'instruction', 'block', 'varDeclaration', 'shortDecl', 
			'printStmt', 'assignment', 'ifStmt', 'forStmt', 'repeatStmt', 'forInit', 
			'forUpdate', 'switchStmt', 'caseBlock', 'defaultBlock', 'transferStmt', 
			'typeList', 'funcDeclaration', 'params', 'param', 'call', 'returnStmt', 
			'callStmt', 'idList', 'expressionList', 'type', 'expression', 'atom'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, "'var'", null, "'float32'", "'bool'", "'string'", "'rune'", 
		    "'fmt.Print'", "'fmt.Println'", "'if'", "'else'", "'for'", "'break'", 
		    "'continue'", "'func'", "'return'", "'array'", "'struct'", "'type'", 
		    "'const'", "'now'", "'substr'", null, "'repeat'", "':='", "'..'", 
		    "'.'", "'&'", "'switch'", "'case'", "'default'", "'+='", "'-='", "'*='", 
		    "'/='", "'nil'", "'in'", "'not'", "'++'", "'--'", "'+'", "'-'", "'*'", 
		    "'/'", "'%'", "'=='", "'!='", "'>'", "'<'", "'>='", "'<='", "'&&'", 
		    "'||'", "'!'", "'='", "'('", "')'", "'{'", "'}'", "','", "';'", "':'", 
		    "'['", "']'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, "KW_VAR", "KW_INT", "KW_FLOAT", "KW_BOOL", "KW_STRING", "KW_RUNE", 
		    "KW_PRINT", "KW_PRINTLN", "KW_IF", "KW_ELSE", "KW_FOR", "KW_BREAK", 
		    "KW_CONTINUE", "KW_FUNC", "KW_RETURN", "KW_ARRAY", "KW_STRUCT", "KW_TYPE", 
		    "KW_CONST", "KW_NOW", "KW_SUBSTR", "KW_TYPEOF", "KW_REPEAT", "DECL_SHORT", 
		    "DOTDOT", "DOT", "AMPERSAND", "KW_SWITCH", "KW_CASE", "KW_DEFAULT", 
		    "ADD_ASSIGN", "SUB_ASSIGN", "MUL_ASSIGN", "DIV_ASSIGN", "KW_NIL", 
		    "KW_IN", "KW_NOT", "INC", "DEC", "PLUS", "MINUS", "MUL", "DIV", "MOD", 
		    "EQ", "NEQ", "GT", "LT", "GTE", "LTE", "AND", "OR", "NOT", "ASSIGN", 
		    "LPAREN", "RPAREN", "LBRACE", "RBRACE", "COMMA", "SEMI", "COLON", 
		    "LBRACKET", "RBRACKET", "BOOL_LITERAL", "INT_LITERAL", "FLOAT_LITERAL", 
		    "STRING_LITERAL", "RUNE_LITERAL", "ID", "WS", "COMMENT", "BLOCK_COMMENT"
		];

		private const SERIALIZED_ATN =
			[4, 1, 72, 444, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 2, 15, 7, 15, 2, 16, 7, 16, 2, 17, 7, 17, 2, 18, 7, 18, 2, 19, 
		    7, 19, 2, 20, 7, 20, 2, 21, 7, 21, 2, 22, 7, 22, 2, 23, 7, 23, 2, 
		    24, 7, 24, 2, 25, 7, 25, 2, 26, 7, 26, 2, 27, 7, 27, 2, 28, 7, 28, 
		    1, 0, 4, 0, 60, 8, 0, 11, 0, 12, 0, 61, 1, 0, 1, 0, 1, 1, 1, 1, 1, 
		    1, 3, 1, 69, 8, 1, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 76, 8, 2, 1, 
		    2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 83, 8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 
		    1, 2, 4, 2, 90, 8, 2, 11, 2, 12, 2, 91, 1, 2, 1, 2, 1, 2, 3, 2, 97, 
		    8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 5, 2, 104, 8, 2, 10, 2, 12, 2, 
		    107, 9, 2, 1, 2, 1, 2, 1, 2, 1, 2, 4, 2, 113, 8, 2, 11, 2, 12, 2, 
		    114, 1, 2, 1, 2, 1, 2, 3, 2, 120, 8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 
		    2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 
		    2, 137, 8, 2, 1, 2, 1, 2, 3, 2, 141, 8, 2, 1, 2, 3, 2, 144, 8, 2, 
		    1, 3, 1, 3, 5, 3, 148, 8, 3, 10, 3, 12, 3, 151, 9, 3, 1, 3, 1, 3, 
		    1, 4, 1, 4, 1, 4, 1, 4, 1, 4, 3, 4, 160, 8, 4, 1, 4, 3, 4, 163, 8, 
		    4, 1, 5, 1, 5, 1, 5, 1, 5, 1, 6, 1, 6, 1, 6, 3, 6, 172, 8, 6, 1, 6, 
		    1, 6, 3, 6, 176, 8, 6, 1, 7, 1, 7, 1, 7, 1, 7, 3, 7, 182, 8, 7, 1, 
		    8, 1, 8, 1, 8, 1, 8, 1, 8, 3, 8, 189, 8, 8, 1, 9, 1, 9, 1, 9, 1, 9, 
		    1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 3, 9, 
		    205, 8, 9, 1, 10, 1, 10, 1, 10, 1, 10, 1, 11, 1, 11, 3, 11, 213, 8, 
		    11, 1, 12, 1, 12, 1, 12, 3, 12, 218, 8, 12, 1, 13, 1, 13, 1, 13, 1, 
		    13, 5, 13, 224, 8, 13, 10, 13, 12, 13, 227, 9, 13, 1, 13, 3, 13, 230, 
		    8, 13, 1, 13, 1, 13, 1, 14, 1, 14, 1, 14, 1, 14, 5, 14, 238, 8, 14, 
		    10, 14, 12, 14, 241, 9, 14, 1, 15, 1, 15, 1, 15, 5, 15, 246, 8, 15, 
		    10, 15, 12, 15, 249, 9, 15, 1, 16, 1, 16, 1, 16, 1, 17, 1, 17, 1, 
		    17, 5, 17, 257, 8, 17, 10, 17, 12, 17, 260, 9, 17, 1, 18, 1, 18, 1, 
		    18, 1, 18, 3, 18, 266, 8, 18, 1, 18, 1, 18, 1, 18, 1, 18, 1, 18, 1, 
		    18, 3, 18, 274, 8, 18, 1, 18, 1, 18, 1, 19, 1, 19, 1, 19, 5, 19, 281, 
		    8, 19, 10, 19, 12, 19, 284, 9, 19, 1, 20, 1, 20, 1, 20, 1, 21, 1, 
		    21, 1, 21, 3, 21, 292, 8, 21, 1, 21, 1, 21, 1, 22, 1, 22, 3, 22, 298, 
		    8, 22, 1, 22, 3, 22, 301, 8, 22, 1, 23, 1, 23, 3, 23, 305, 8, 23, 
		    1, 24, 1, 24, 1, 24, 5, 24, 310, 8, 24, 10, 24, 12, 24, 313, 9, 24, 
		    1, 25, 1, 25, 1, 25, 5, 25, 318, 8, 25, 10, 25, 12, 25, 321, 9, 25, 
		    1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 1, 26, 3, 26, 331, 
		    8, 26, 1, 26, 1, 26, 3, 26, 335, 8, 26, 1, 27, 1, 27, 1, 27, 1, 27, 
		    1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 
		    27, 1, 27, 1, 27, 1, 27, 3, 27, 354, 8, 27, 1, 27, 1, 27, 1, 27, 3, 
		    27, 359, 8, 27, 1, 27, 1, 27, 1, 27, 1, 27, 3, 27, 365, 8, 27, 1, 
		    27, 1, 27, 1, 27, 1, 27, 3, 27, 371, 8, 27, 1, 27, 1, 27, 1, 27, 1, 
		    27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 
		    1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 3, 27, 392, 8, 27, 1, 27, 
		    1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 
		    27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 
		    1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 
		    27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 1, 27, 
		    1, 27, 1, 27, 1, 27, 1, 27, 5, 27, 437, 8, 27, 10, 27, 12, 27, 440, 
		    9, 27, 1, 28, 1, 28, 1, 28, 0, 1, 54, 29, 0, 2, 4, 6, 8, 10, 12, 14, 
		    16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36, 38, 40, 42, 44, 46, 48, 
		    50, 52, 54, 56, 0, 9, 1, 0, 38, 39, 1, 0, 7, 8, 2, 0, 31, 34, 54, 
		    54, 1, 0, 12, 13, 1, 0, 42, 44, 1, 0, 40, 41, 1, 0, 47, 50, 1, 0, 
		    45, 46, 2, 0, 35, 35, 64, 69, 502, 0, 59, 1, 0, 0, 0, 2, 65, 1, 0, 
		    0, 0, 4, 143, 1, 0, 0, 0, 6, 145, 1, 0, 0, 0, 8, 154, 1, 0, 0, 0, 
		    10, 164, 1, 0, 0, 0, 12, 168, 1, 0, 0, 0, 14, 177, 1, 0, 0, 0, 16, 
		    183, 1, 0, 0, 0, 18, 204, 1, 0, 0, 0, 20, 206, 1, 0, 0, 0, 22, 212, 
		    1, 0, 0, 0, 24, 217, 1, 0, 0, 0, 26, 219, 1, 0, 0, 0, 28, 233, 1, 
		    0, 0, 0, 30, 242, 1, 0, 0, 0, 32, 250, 1, 0, 0, 0, 34, 253, 1, 0, 
		    0, 0, 36, 261, 1, 0, 0, 0, 38, 277, 1, 0, 0, 0, 40, 285, 1, 0, 0, 
		    0, 42, 288, 1, 0, 0, 0, 44, 295, 1, 0, 0, 0, 46, 302, 1, 0, 0, 0, 
		    48, 306, 1, 0, 0, 0, 50, 314, 1, 0, 0, 0, 52, 334, 1, 0, 0, 0, 54, 
		    391, 1, 0, 0, 0, 56, 441, 1, 0, 0, 0, 58, 60, 3, 4, 2, 0, 59, 58, 
		    1, 0, 0, 0, 60, 61, 1, 0, 0, 0, 61, 59, 1, 0, 0, 0, 61, 62, 1, 0, 
		    0, 0, 62, 63, 1, 0, 0, 0, 63, 64, 5, 0, 0, 1, 64, 1, 1, 0, 0, 0, 65, 
		    66, 5, 69, 0, 0, 66, 68, 3, 52, 26, 0, 67, 69, 5, 60, 0, 0, 68, 67, 
		    1, 0, 0, 0, 68, 69, 1, 0, 0, 0, 69, 3, 1, 0, 0, 0, 70, 144, 3, 8, 
		    4, 0, 71, 144, 3, 14, 7, 0, 72, 73, 5, 69, 0, 0, 73, 75, 7, 0, 0, 
		    0, 74, 76, 5, 60, 0, 0, 75, 74, 1, 0, 0, 0, 75, 76, 1, 0, 0, 0, 76, 
		    144, 1, 0, 0, 0, 77, 78, 5, 42, 0, 0, 78, 79, 3, 54, 27, 0, 79, 80, 
		    5, 54, 0, 0, 80, 82, 3, 54, 27, 0, 81, 83, 5, 60, 0, 0, 82, 81, 1, 
		    0, 0, 0, 82, 83, 1, 0, 0, 0, 83, 144, 1, 0, 0, 0, 84, 89, 5, 69, 0, 
		    0, 85, 86, 5, 62, 0, 0, 86, 87, 3, 54, 27, 0, 87, 88, 5, 63, 0, 0, 
		    88, 90, 1, 0, 0, 0, 89, 85, 1, 0, 0, 0, 90, 91, 1, 0, 0, 0, 91, 89, 
		    1, 0, 0, 0, 91, 92, 1, 0, 0, 0, 92, 93, 1, 0, 0, 0, 93, 94, 5, 54, 
		    0, 0, 94, 96, 3, 54, 27, 0, 95, 97, 5, 60, 0, 0, 96, 95, 1, 0, 0, 
		    0, 96, 97, 1, 0, 0, 0, 97, 144, 1, 0, 0, 0, 98, 99, 5, 18, 0, 0, 99, 
		    100, 5, 69, 0, 0, 100, 101, 5, 17, 0, 0, 101, 105, 5, 57, 0, 0, 102, 
		    104, 3, 2, 1, 0, 103, 102, 1, 0, 0, 0, 104, 107, 1, 0, 0, 0, 105, 
		    103, 1, 0, 0, 0, 105, 106, 1, 0, 0, 0, 106, 108, 1, 0, 0, 0, 107, 
		    105, 1, 0, 0, 0, 108, 144, 5, 58, 0, 0, 109, 112, 5, 69, 0, 0, 110, 
		    111, 5, 26, 0, 0, 111, 113, 5, 69, 0, 0, 112, 110, 1, 0, 0, 0, 113, 
		    114, 1, 0, 0, 0, 114, 112, 1, 0, 0, 0, 114, 115, 1, 0, 0, 0, 115, 
		    116, 1, 0, 0, 0, 116, 117, 5, 54, 0, 0, 117, 119, 3, 54, 27, 0, 118, 
		    120, 5, 60, 0, 0, 119, 118, 1, 0, 0, 0, 119, 120, 1, 0, 0, 0, 120, 
		    144, 1, 0, 0, 0, 121, 144, 3, 12, 6, 0, 122, 144, 3, 16, 8, 0, 123, 
		    144, 3, 26, 13, 0, 124, 144, 3, 18, 9, 0, 125, 144, 3, 32, 16, 0, 
		    126, 144, 3, 36, 18, 0, 127, 144, 3, 44, 22, 0, 128, 144, 3, 46, 23, 
		    0, 129, 144, 3, 6, 3, 0, 130, 131, 5, 19, 0, 0, 131, 132, 5, 69, 0, 
		    0, 132, 133, 3, 52, 26, 0, 133, 134, 5, 54, 0, 0, 134, 136, 3, 54, 
		    27, 0, 135, 137, 5, 60, 0, 0, 136, 135, 1, 0, 0, 0, 136, 137, 1, 0, 
		    0, 0, 137, 144, 1, 0, 0, 0, 138, 140, 3, 10, 5, 0, 139, 141, 5, 60, 
		    0, 0, 140, 139, 1, 0, 0, 0, 140, 141, 1, 0, 0, 0, 141, 144, 1, 0, 
		    0, 0, 142, 144, 3, 20, 10, 0, 143, 70, 1, 0, 0, 0, 143, 71, 1, 0, 
		    0, 0, 143, 72, 1, 0, 0, 0, 143, 77, 1, 0, 0, 0, 143, 84, 1, 0, 0, 
		    0, 143, 98, 1, 0, 0, 0, 143, 109, 1, 0, 0, 0, 143, 121, 1, 0, 0, 0, 
		    143, 122, 1, 0, 0, 0, 143, 123, 1, 0, 0, 0, 143, 124, 1, 0, 0, 0, 
		    143, 125, 1, 0, 0, 0, 143, 126, 1, 0, 0, 0, 143, 127, 1, 0, 0, 0, 
		    143, 128, 1, 0, 0, 0, 143, 129, 1, 0, 0, 0, 143, 130, 1, 0, 0, 0, 
		    143, 138, 1, 0, 0, 0, 143, 142, 1, 0, 0, 0, 144, 5, 1, 0, 0, 0, 145, 
		    149, 5, 57, 0, 0, 146, 148, 3, 4, 2, 0, 147, 146, 1, 0, 0, 0, 148, 
		    151, 1, 0, 0, 0, 149, 147, 1, 0, 0, 0, 149, 150, 1, 0, 0, 0, 150, 
		    152, 1, 0, 0, 0, 151, 149, 1, 0, 0, 0, 152, 153, 5, 58, 0, 0, 153, 
		    7, 1, 0, 0, 0, 154, 155, 5, 1, 0, 0, 155, 156, 3, 48, 24, 0, 156, 
		    159, 3, 52, 26, 0, 157, 158, 5, 54, 0, 0, 158, 160, 3, 50, 25, 0, 
		    159, 157, 1, 0, 0, 0, 159, 160, 1, 0, 0, 0, 160, 162, 1, 0, 0, 0, 
		    161, 163, 5, 60, 0, 0, 162, 161, 1, 0, 0, 0, 162, 163, 1, 0, 0, 0, 
		    163, 9, 1, 0, 0, 0, 164, 165, 3, 48, 24, 0, 165, 166, 5, 24, 0, 0, 
		    166, 167, 3, 50, 25, 0, 167, 11, 1, 0, 0, 0, 168, 169, 7, 1, 0, 0, 
		    169, 171, 5, 55, 0, 0, 170, 172, 3, 50, 25, 0, 171, 170, 1, 0, 0, 
		    0, 171, 172, 1, 0, 0, 0, 172, 173, 1, 0, 0, 0, 173, 175, 5, 56, 0, 
		    0, 174, 176, 5, 60, 0, 0, 175, 174, 1, 0, 0, 0, 175, 176, 1, 0, 0, 
		    0, 176, 13, 1, 0, 0, 0, 177, 178, 5, 69, 0, 0, 178, 179, 7, 2, 0, 
		    0, 179, 181, 3, 54, 27, 0, 180, 182, 5, 60, 0, 0, 181, 180, 1, 0, 
		    0, 0, 181, 182, 1, 0, 0, 0, 182, 15, 1, 0, 0, 0, 183, 184, 5, 9, 0, 
		    0, 184, 185, 3, 54, 27, 0, 185, 188, 3, 6, 3, 0, 186, 187, 5, 10, 
		    0, 0, 187, 189, 3, 6, 3, 0, 188, 186, 1, 0, 0, 0, 188, 189, 1, 0, 
		    0, 0, 189, 17, 1, 0, 0, 0, 190, 191, 5, 11, 0, 0, 191, 205, 3, 6, 
		    3, 0, 192, 193, 5, 11, 0, 0, 193, 194, 3, 54, 27, 0, 194, 195, 3, 
		    6, 3, 0, 195, 205, 1, 0, 0, 0, 196, 197, 5, 11, 0, 0, 197, 198, 3, 
		    22, 11, 0, 198, 199, 5, 60, 0, 0, 199, 200, 3, 54, 27, 0, 200, 201, 
		    5, 60, 0, 0, 201, 202, 3, 24, 12, 0, 202, 203, 3, 6, 3, 0, 203, 205, 
		    1, 0, 0, 0, 204, 190, 1, 0, 0, 0, 204, 192, 1, 0, 0, 0, 204, 196, 
		    1, 0, 0, 0, 205, 19, 1, 0, 0, 0, 206, 207, 5, 23, 0, 0, 207, 208, 
		    3, 54, 27, 0, 208, 209, 3, 6, 3, 0, 209, 21, 1, 0, 0, 0, 210, 213, 
		    3, 14, 7, 0, 211, 213, 3, 10, 5, 0, 212, 210, 1, 0, 0, 0, 212, 211, 
		    1, 0, 0, 0, 213, 23, 1, 0, 0, 0, 214, 218, 3, 14, 7, 0, 215, 216, 
		    5, 69, 0, 0, 216, 218, 7, 0, 0, 0, 217, 214, 1, 0, 0, 0, 217, 215, 
		    1, 0, 0, 0, 218, 25, 1, 0, 0, 0, 219, 220, 5, 28, 0, 0, 220, 221, 
		    3, 54, 27, 0, 221, 225, 5, 57, 0, 0, 222, 224, 3, 28, 14, 0, 223, 
		    222, 1, 0, 0, 0, 224, 227, 1, 0, 0, 0, 225, 223, 1, 0, 0, 0, 225, 
		    226, 1, 0, 0, 0, 226, 229, 1, 0, 0, 0, 227, 225, 1, 0, 0, 0, 228, 
		    230, 3, 30, 15, 0, 229, 228, 1, 0, 0, 0, 229, 230, 1, 0, 0, 0, 230, 
		    231, 1, 0, 0, 0, 231, 232, 5, 58, 0, 0, 232, 27, 1, 0, 0, 0, 233, 
		    234, 5, 29, 0, 0, 234, 235, 3, 54, 27, 0, 235, 239, 5, 61, 0, 0, 236, 
		    238, 3, 4, 2, 0, 237, 236, 1, 0, 0, 0, 238, 241, 1, 0, 0, 0, 239, 
		    237, 1, 0, 0, 0, 239, 240, 1, 0, 0, 0, 240, 29, 1, 0, 0, 0, 241, 239, 
		    1, 0, 0, 0, 242, 243, 5, 30, 0, 0, 243, 247, 5, 61, 0, 0, 244, 246, 
		    3, 4, 2, 0, 245, 244, 1, 0, 0, 0, 246, 249, 1, 0, 0, 0, 247, 245, 
		    1, 0, 0, 0, 247, 248, 1, 0, 0, 0, 248, 31, 1, 0, 0, 0, 249, 247, 1, 
		    0, 0, 0, 250, 251, 7, 3, 0, 0, 251, 252, 5, 60, 0, 0, 252, 33, 1, 
		    0, 0, 0, 253, 258, 3, 52, 26, 0, 254, 255, 5, 59, 0, 0, 255, 257, 
		    3, 52, 26, 0, 256, 254, 1, 0, 0, 0, 257, 260, 1, 0, 0, 0, 258, 256, 
		    1, 0, 0, 0, 258, 259, 1, 0, 0, 0, 259, 35, 1, 0, 0, 0, 260, 258, 1, 
		    0, 0, 0, 261, 262, 5, 14, 0, 0, 262, 263, 5, 69, 0, 0, 263, 265, 5, 
		    55, 0, 0, 264, 266, 3, 38, 19, 0, 265, 264, 1, 0, 0, 0, 265, 266, 
		    1, 0, 0, 0, 266, 267, 1, 0, 0, 0, 267, 273, 5, 56, 0, 0, 268, 274, 
		    3, 52, 26, 0, 269, 270, 5, 55, 0, 0, 270, 271, 3, 34, 17, 0, 271, 
		    272, 5, 56, 0, 0, 272, 274, 1, 0, 0, 0, 273, 268, 1, 0, 0, 0, 273, 
		    269, 1, 0, 0, 0, 273, 274, 1, 0, 0, 0, 274, 275, 1, 0, 0, 0, 275, 
		    276, 3, 6, 3, 0, 276, 37, 1, 0, 0, 0, 277, 282, 3, 40, 20, 0, 278, 
		    279, 5, 59, 0, 0, 279, 281, 3, 40, 20, 0, 280, 278, 1, 0, 0, 0, 281, 
		    284, 1, 0, 0, 0, 282, 280, 1, 0, 0, 0, 282, 283, 1, 0, 0, 0, 283, 
		    39, 1, 0, 0, 0, 284, 282, 1, 0, 0, 0, 285, 286, 5, 69, 0, 0, 286, 
		    287, 3, 52, 26, 0, 287, 41, 1, 0, 0, 0, 288, 289, 5, 69, 0, 0, 289, 
		    291, 5, 55, 0, 0, 290, 292, 3, 50, 25, 0, 291, 290, 1, 0, 0, 0, 291, 
		    292, 1, 0, 0, 0, 292, 293, 1, 0, 0, 0, 293, 294, 5, 56, 0, 0, 294, 
		    43, 1, 0, 0, 0, 295, 297, 5, 15, 0, 0, 296, 298, 3, 50, 25, 0, 297, 
		    296, 1, 0, 0, 0, 297, 298, 1, 0, 0, 0, 298, 300, 1, 0, 0, 0, 299, 
		    301, 5, 60, 0, 0, 300, 299, 1, 0, 0, 0, 300, 301, 1, 0, 0, 0, 301, 
		    45, 1, 0, 0, 0, 302, 304, 3, 42, 21, 0, 303, 305, 5, 60, 0, 0, 304, 
		    303, 1, 0, 0, 0, 304, 305, 1, 0, 0, 0, 305, 47, 1, 0, 0, 0, 306, 311, 
		    5, 69, 0, 0, 307, 308, 5, 59, 0, 0, 308, 310, 5, 69, 0, 0, 309, 307, 
		    1, 0, 0, 0, 310, 313, 1, 0, 0, 0, 311, 309, 1, 0, 0, 0, 311, 312, 
		    1, 0, 0, 0, 312, 49, 1, 0, 0, 0, 313, 311, 1, 0, 0, 0, 314, 319, 3, 
		    54, 27, 0, 315, 316, 5, 59, 0, 0, 316, 318, 3, 54, 27, 0, 317, 315, 
		    1, 0, 0, 0, 318, 321, 1, 0, 0, 0, 319, 317, 1, 0, 0, 0, 319, 320, 
		    1, 0, 0, 0, 320, 51, 1, 0, 0, 0, 321, 319, 1, 0, 0, 0, 322, 335, 5, 
		    2, 0, 0, 323, 335, 5, 3, 0, 0, 324, 335, 5, 4, 0, 0, 325, 335, 5, 
		    5, 0, 0, 326, 335, 5, 6, 0, 0, 327, 335, 5, 69, 0, 0, 328, 330, 5, 
		    62, 0, 0, 329, 331, 3, 54, 27, 0, 330, 329, 1, 0, 0, 0, 330, 331, 
		    1, 0, 0, 0, 331, 332, 1, 0, 0, 0, 332, 333, 5, 63, 0, 0, 333, 335, 
		    3, 52, 26, 0, 334, 322, 1, 0, 0, 0, 334, 323, 1, 0, 0, 0, 334, 324, 
		    1, 0, 0, 0, 334, 325, 1, 0, 0, 0, 334, 326, 1, 0, 0, 0, 334, 327, 
		    1, 0, 0, 0, 334, 328, 1, 0, 0, 0, 335, 53, 1, 0, 0, 0, 336, 337, 6, 
		    27, -1, 0, 337, 338, 5, 27, 0, 0, 338, 392, 3, 54, 27, 21, 339, 340, 
		    5, 42, 0, 0, 340, 392, 3, 54, 27, 20, 341, 342, 5, 41, 0, 0, 342, 
		    392, 3, 54, 27, 19, 343, 344, 5, 53, 0, 0, 344, 392, 3, 54, 27, 18, 
		    345, 346, 5, 55, 0, 0, 346, 347, 3, 54, 27, 0, 347, 348, 5, 56, 0, 
		    0, 348, 392, 1, 0, 0, 0, 349, 392, 3, 42, 21, 0, 350, 351, 5, 69, 
		    0, 0, 351, 353, 5, 57, 0, 0, 352, 354, 3, 50, 25, 0, 353, 352, 1, 
		    0, 0, 0, 353, 354, 1, 0, 0, 0, 354, 355, 1, 0, 0, 0, 355, 392, 5, 
		    58, 0, 0, 356, 358, 5, 62, 0, 0, 357, 359, 3, 54, 27, 0, 358, 357, 
		    1, 0, 0, 0, 358, 359, 1, 0, 0, 0, 359, 360, 1, 0, 0, 0, 360, 361, 
		    5, 63, 0, 0, 361, 362, 3, 52, 26, 0, 362, 364, 5, 57, 0, 0, 363, 365, 
		    3, 50, 25, 0, 364, 363, 1, 0, 0, 0, 364, 365, 1, 0, 0, 0, 365, 366, 
		    1, 0, 0, 0, 366, 367, 5, 58, 0, 0, 367, 392, 1, 0, 0, 0, 368, 370, 
		    5, 57, 0, 0, 369, 371, 3, 50, 25, 0, 370, 369, 1, 0, 0, 0, 370, 371, 
		    1, 0, 0, 0, 371, 372, 1, 0, 0, 0, 372, 392, 5, 58, 0, 0, 373, 374, 
		    5, 20, 0, 0, 374, 375, 5, 55, 0, 0, 375, 392, 5, 56, 0, 0, 376, 377, 
		    5, 21, 0, 0, 377, 378, 5, 55, 0, 0, 378, 379, 3, 54, 27, 0, 379, 380, 
		    5, 59, 0, 0, 380, 381, 3, 54, 27, 0, 381, 382, 5, 59, 0, 0, 382, 383, 
		    3, 54, 27, 0, 383, 384, 5, 56, 0, 0, 384, 392, 1, 0, 0, 0, 385, 386, 
		    5, 22, 0, 0, 386, 387, 5, 55, 0, 0, 387, 388, 3, 54, 27, 0, 388, 389, 
		    5, 56, 0, 0, 389, 392, 1, 0, 0, 0, 390, 392, 3, 56, 28, 0, 391, 336, 
		    1, 0, 0, 0, 391, 339, 1, 0, 0, 0, 391, 341, 1, 0, 0, 0, 391, 343, 
		    1, 0, 0, 0, 391, 345, 1, 0, 0, 0, 391, 349, 1, 0, 0, 0, 391, 350, 
		    1, 0, 0, 0, 391, 356, 1, 0, 0, 0, 391, 368, 1, 0, 0, 0, 391, 373, 
		    1, 0, 0, 0, 391, 376, 1, 0, 0, 0, 391, 385, 1, 0, 0, 0, 391, 390, 
		    1, 0, 0, 0, 392, 438, 1, 0, 0, 0, 393, 394, 10, 17, 0, 0, 394, 395, 
		    7, 4, 0, 0, 395, 437, 3, 54, 27, 18, 396, 397, 10, 16, 0, 0, 397, 
		    398, 7, 5, 0, 0, 398, 437, 3, 54, 27, 17, 399, 400, 10, 15, 0, 0, 
		    400, 401, 7, 6, 0, 0, 401, 437, 3, 54, 27, 16, 402, 403, 10, 14, 0, 
		    0, 403, 404, 7, 7, 0, 0, 404, 437, 3, 54, 27, 15, 405, 406, 10, 11, 
		    0, 0, 406, 407, 5, 51, 0, 0, 407, 437, 3, 54, 27, 12, 408, 409, 10, 
		    10, 0, 0, 409, 410, 5, 52, 0, 0, 410, 437, 3, 54, 27, 11, 411, 412, 
		    10, 23, 0, 0, 412, 413, 5, 62, 0, 0, 413, 414, 3, 54, 27, 0, 414, 
		    415, 5, 63, 0, 0, 415, 437, 1, 0, 0, 0, 416, 417, 10, 22, 0, 0, 417, 
		    418, 5, 26, 0, 0, 418, 437, 5, 69, 0, 0, 419, 420, 10, 13, 0, 0, 420, 
		    421, 5, 36, 0, 0, 421, 422, 5, 62, 0, 0, 422, 423, 3, 54, 27, 0, 423, 
		    424, 5, 25, 0, 0, 424, 425, 3, 54, 27, 0, 425, 426, 5, 63, 0, 0, 426, 
		    437, 1, 0, 0, 0, 427, 428, 10, 12, 0, 0, 428, 429, 5, 37, 0, 0, 429, 
		    430, 5, 36, 0, 0, 430, 431, 5, 62, 0, 0, 431, 432, 3, 54, 27, 0, 432, 
		    433, 5, 25, 0, 0, 433, 434, 3, 54, 27, 0, 434, 435, 5, 63, 0, 0, 435, 
		    437, 1, 0, 0, 0, 436, 393, 1, 0, 0, 0, 436, 396, 1, 0, 0, 0, 436, 
		    399, 1, 0, 0, 0, 436, 402, 1, 0, 0, 0, 436, 405, 1, 0, 0, 0, 436, 
		    408, 1, 0, 0, 0, 436, 411, 1, 0, 0, 0, 436, 416, 1, 0, 0, 0, 436, 
		    419, 1, 0, 0, 0, 436, 427, 1, 0, 0, 0, 437, 440, 1, 0, 0, 0, 438, 
		    436, 1, 0, 0, 0, 438, 439, 1, 0, 0, 0, 439, 55, 1, 0, 0, 0, 440, 438, 
		    1, 0, 0, 0, 441, 442, 7, 8, 0, 0, 442, 57, 1, 0, 0, 0, 45, 61, 68, 
		    75, 82, 91, 96, 105, 114, 119, 136, 140, 143, 149, 159, 162, 171, 
		    175, 181, 188, 204, 212, 217, 225, 229, 239, 247, 258, 265, 273, 282, 
		    291, 297, 300, 304, 311, 319, 330, 334, 353, 358, 364, 370, 391, 436, 
		    438];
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
		        $this->setState(59); 
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        do {
		        	$this->setState(58);
		        	$this->instruction();
		        	$this->setState(61); 
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        } while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 144119586400041858) !== 0) || $_la === self::ID);
		        $this->setState(63);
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
		        $this->setState(65);
		        $this->match(self::ID);
		        $this->setState(66);
		        $this->type();
		        $this->setState(68);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(67);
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
		        $this->setState(143);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 11, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\VarDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(70);
		        	    $this->varDeclaration();
		        	break;

		        	case 2:
		        	    $localContext = new Context\AssignInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(71);
		        	    $this->assignment();
		        	break;

		        	case 3:
		        	    $localContext = new Context\IncDecInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(72);
		        	    $this->match(self::ID);
		        	    $this->setState(73);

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
		        	    $this->setState(75);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(74);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 4:
		        	    $localContext = new Context\AssignPointerInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(77);
		        	    $this->match(self::MUL);
		        	    $this->setState(78);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(79);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(80);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(82);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(81);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 5:
		        	    $localContext = new Context\AssignArrayInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(84);
		        	    $this->match(self::ID);
		        	    $this->setState(89); 
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    do {
		        	    	$this->setState(85);
		        	    	$this->match(self::LBRACKET);
		        	    	$this->setState(86);
		        	    	$localContext->expression = $this->recursiveExpression(0);
		        	    	$localContext->indexes[] = $localContext->expression;
		        	    	$this->setState(87);
		        	    	$this->match(self::RBRACKET);
		        	    	$this->setState(91); 
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    } while ($_la === self::LBRACKET);
		        	    $this->setState(93);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(94);
		        	    $localContext->val = $this->recursiveExpression(0);
		        	    $this->setState(96);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(95);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 6:
		        	    $localContext = new Context\StructDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(98);
		        	    $this->match(self::KW_TYPE);
		        	    $this->setState(99);
		        	    $this->match(self::ID);
		        	    $this->setState(100);
		        	    $this->match(self::KW_STRUCT);
		        	    $this->setState(101);
		        	    $this->match(self::LBRACE);
		        	    $this->setState(105);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while ($_la === self::ID) {
		        	    	$this->setState(102);
		        	    	$this->structField();
		        	    	$this->setState(107);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(108);
		        	    $this->match(self::RBRACE);
		        	break;

		        	case 7:
		        	    $localContext = new Context\AssignStructInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(109);
		        	    $this->match(self::ID);
		        	    $this->setState(112); 
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    do {
		        	    	$this->setState(110);
		        	    	$this->match(self::DOT);
		        	    	$this->setState(111);
		        	    	$this->match(self::ID);
		        	    	$this->setState(114); 
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    } while ($_la === self::DOT);
		        	    $this->setState(116);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(117);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(119);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(118);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 8:
		        	    $localContext = new Context\PrintInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(121);
		        	    $this->printStmt();
		        	break;

		        	case 9:
		        	    $localContext = new Context\IfInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 9);
		        	    $this->setState(122);
		        	    $this->ifStmt();
		        	break;

		        	case 10:
		        	    $localContext = new Context\SwitchInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 10);
		        	    $this->setState(123);
		        	    $this->switchStmt();
		        	break;

		        	case 11:
		        	    $localContext = new Context\ForInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 11);
		        	    $this->setState(124);
		        	    $this->forStmt();
		        	break;

		        	case 12:
		        	    $localContext = new Context\TransferInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 12);
		        	    $this->setState(125);
		        	    $this->transferStmt();
		        	break;

		        	case 13:
		        	    $localContext = new Context\FuncDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 13);
		        	    $this->setState(126);
		        	    $this->funcDeclaration();
		        	break;

		        	case 14:
		        	    $localContext = new Context\ReturnInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 14);
		        	    $this->setState(127);
		        	    $this->returnStmt();
		        	break;

		        	case 15:
		        	    $localContext = new Context\CallInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 15);
		        	    $this->setState(128);
		        	    $this->callStmt();
		        	break;

		        	case 16:
		        	    $localContext = new Context\BlockInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 16);
		        	    $this->setState(129);
		        	    $this->block();
		        	break;

		        	case 17:
		        	    $localContext = new Context\ConstDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 17);
		        	    $this->setState(130);
		        	    $this->match(self::KW_CONST);
		        	    $this->setState(131);
		        	    $this->match(self::ID);
		        	    $this->setState(132);
		        	    $this->type();
		        	    $this->setState(133);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(134);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(136);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(135);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 18:
		        	    $localContext = new Context\ShortDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 18);
		        	    $this->setState(138);
		        	    $this->shortDecl();
		        	    $this->setState(140);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(139);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 19:
		        	    $localContext = new Context\RepeatInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 19);
		        	    $this->setState(142);
		        	    $this->repeatStmt();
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
		        $this->setState(145);
		        $this->match(self::LBRACE);
		        $this->setState(149);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 144119586400041858) !== 0) || $_la === self::ID) {
		        	$this->setState(146);
		        	$this->instruction();
		        	$this->setState(151);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(152);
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
		        $this->setState(154);
		        $this->match(self::KW_VAR);
		        $this->setState(155);
		        $this->idList();
		        $this->setState(156);
		        $this->type();
		        $this->setState(159);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ASSIGN) {
		        	$this->setState(157);
		        	$this->match(self::ASSIGN);
		        	$this->setState(158);
		        	$this->expressionList();
		        }
		        $this->setState(162);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(161);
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
		        $this->setState(164);
		        $this->idList();
		        $this->setState(165);
		        $this->match(self::DECL_SHORT);
		        $this->setState(166);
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
		        $this->setState(168);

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
		        $this->setState(169);
		        $this->match(self::LPAREN);
		        $this->setState(171);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
		        	$this->setState(170);
		        	$this->expressionList();
		        }
		        $this->setState(173);
		        $this->match(self::RPAREN);
		        $this->setState(175);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(174);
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
		        $this->setState(177);
		        $this->match(self::ID);
		        $this->setState(178);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 18014430721736704) !== 0))) {
		        $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		        $this->setState(179);
		        $this->recursiveExpression(0);
		        $this->setState(181);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 17, $this->ctx)) {
		            case 1:
		        	    $this->setState(180);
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
		        $this->setState(183);
		        $this->match(self::KW_IF);
		        $this->setState(184);
		        $this->recursiveExpression(0);
		        $this->setState(185);
		        $this->block();
		        $this->setState(188);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::KW_ELSE) {
		        	$this->setState(186);
		        	$this->match(self::KW_ELSE);
		        	$this->setState(187);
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
		        $this->setState(204);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 19, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ForInfiniteContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(190);
		        	    $this->match(self::KW_FOR);
		        	    $this->setState(191);
		        	    $this->block();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ForWhileContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(192);
		        	    $this->match(self::KW_FOR);
		        	    $this->setState(193);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(194);
		        	    $this->block();
		        	break;

		        	case 3:
		        	    $localContext = new Context\ForClassicContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(196);
		        	    $this->match(self::KW_FOR);
		        	    $this->setState(197);
		        	    $localContext->init = $this->forInit();
		        	    $this->setState(198);
		        	    $this->match(self::SEMI);
		        	    $this->setState(199);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(200);
		        	    $this->match(self::SEMI);
		        	    $this->setState(201);
		        	    $localContext->update = $this->forUpdate();
		        	    $this->setState(202);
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
		public function repeatStmt(): Context\RepeatStmtContext
		{
		    $localContext = new Context\RepeatStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 20, self::RULE_repeatStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(206);
		        $this->match(self::KW_REPEAT);
		        $this->setState(207);
		        $this->recursiveExpression(0);
		        $this->setState(208);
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
		public function forInit(): Context\ForInitContext
		{
		    $localContext = new Context\ForInitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 22, self::RULE_forInit);

		    try {
		        $this->setState(212);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 20, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(210);
		        	    $this->assignment();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(211);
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

		    $this->enterRule($localContext, 24, self::RULE_forUpdate);

		    try {
		        $this->setState(217);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 21, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(214);
		        	    $this->assignment();
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(215);
		        	    $this->match(self::ID);
		        	    $this->setState(216);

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

		    $this->enterRule($localContext, 26, self::RULE_switchStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(219);
		        $this->match(self::KW_SWITCH);
		        $this->setState(220);
		        $this->recursiveExpression(0);
		        $this->setState(221);
		        $this->match(self::LBRACE);
		        $this->setState(225);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::KW_CASE) {
		        	$this->setState(222);
		        	$this->caseBlock();
		        	$this->setState(227);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(229);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::KW_DEFAULT) {
		        	$this->setState(228);
		        	$this->defaultBlock();
		        }
		        $this->setState(231);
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

		    $this->enterRule($localContext, 28, self::RULE_caseBlock);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(233);
		        $this->match(self::KW_CASE);
		        $this->setState(234);
		        $this->recursiveExpression(0);
		        $this->setState(235);
		        $this->match(self::COLON);
		        $this->setState(239);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 144119586400041858) !== 0) || $_la === self::ID) {
		        	$this->setState(236);
		        	$this->instruction();
		        	$this->setState(241);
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

		    $this->enterRule($localContext, 30, self::RULE_defaultBlock);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(242);
		        $this->match(self::KW_DEFAULT);
		        $this->setState(243);
		        $this->match(self::COLON);
		        $this->setState(247);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 144119586400041858) !== 0) || $_la === self::ID) {
		        	$this->setState(244);
		        	$this->instruction();
		        	$this->setState(249);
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

		    $this->enterRule($localContext, 32, self::RULE_transferStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(250);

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
		        $this->setState(251);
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

		    $this->enterRule($localContext, 34, self::RULE_typeList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(253);
		        $this->type();
		        $this->setState(258);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(254);
		        	$this->match(self::COMMA);
		        	$this->setState(255);
		        	$this->type();
		        	$this->setState(260);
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

		    $this->enterRule($localContext, 36, self::RULE_funcDeclaration);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(261);
		        $this->match(self::KW_FUNC);
		        $this->setState(262);
		        $this->match(self::ID);
		        $this->setState(263);
		        $this->match(self::LPAREN);
		        $this->setState(265);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ID) {
		        	$this->setState(264);
		        	$this->params();
		        }
		        $this->setState(267);
		        $this->match(self::RPAREN);
		        $this->setState(273);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::KW_INT:
		            case self::KW_FLOAT:
		            case self::KW_BOOL:
		            case self::KW_STRING:
		            case self::KW_RUNE:
		            case self::LBRACKET:
		            case self::ID:
		            	$this->setState(268);
		            	$this->type();
		            	break;

		            case self::LPAREN:
		            	$this->setState(269);
		            	$this->match(self::LPAREN);
		            	$this->setState(270);
		            	$this->typeList();
		            	$this->setState(271);
		            	$this->match(self::RPAREN);
		            	break;

		            case self::LBRACE:
		            	break;

		        default:
		        	break;
		        }
		        $this->setState(275);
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

		    $this->enterRule($localContext, 38, self::RULE_params);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(277);
		        $this->param();
		        $this->setState(282);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(278);
		        	$this->match(self::COMMA);
		        	$this->setState(279);
		        	$this->param();
		        	$this->setState(284);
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

		    $this->enterRule($localContext, 40, self::RULE_param);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(285);
		        $this->match(self::ID);
		        $this->setState(286);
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

		    $this->enterRule($localContext, 42, self::RULE_call);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(288);
		        $this->match(self::ID);
		        $this->setState(289);
		        $this->match(self::LPAREN);
		        $this->setState(291);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
		        	$this->setState(290);
		        	$this->expressionList();
		        }
		        $this->setState(293);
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

		    $this->enterRule($localContext, 44, self::RULE_returnStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(295);
		        $this->match(self::KW_RETURN);
		        $this->setState(297);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx)) {
		            case 1:
		        	    $this->setState(296);
		        	    $this->expressionList();
		        	break;
		        }
		        $this->setState(300);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(299);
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

		    $this->enterRule($localContext, 46, self::RULE_callStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(302);
		        $this->call();
		        $this->setState(304);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(303);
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

		    $this->enterRule($localContext, 48, self::RULE_idList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(306);
		        $this->match(self::ID);
		        $this->setState(311);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(307);
		        	$this->match(self::COMMA);
		        	$this->setState(308);
		        	$this->match(self::ID);
		        	$this->setState(313);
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

		    $this->enterRule($localContext, 50, self::RULE_expressionList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(314);
		        $this->recursiveExpression(0);
		        $this->setState(319);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(315);
		        	$this->match(self::COMMA);
		        	$this->setState(316);
		        	$this->recursiveExpression(0);
		        	$this->setState(321);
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

		    $this->enterRule($localContext, 52, self::RULE_type);

		    try {
		        $this->setState(334);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::KW_INT:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(322);
		            	$this->match(self::KW_INT);
		            	break;

		            case self::KW_FLOAT:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(323);
		            	$this->match(self::KW_FLOAT);
		            	break;

		            case self::KW_BOOL:
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(324);
		            	$this->match(self::KW_BOOL);
		            	break;

		            case self::KW_STRING:
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(325);
		            	$this->match(self::KW_STRING);
		            	break;

		            case self::KW_RUNE:
		            	$this->enterOuterAlt($localContext, 5);
		            	$this->setState(326);
		            	$this->match(self::KW_RUNE);
		            	break;

		            case self::ID:
		            	$this->enterOuterAlt($localContext, 6);
		            	$this->setState(327);
		            	$this->match(self::ID);
		            	break;

		            case self::LBRACKET:
		            	$this->enterOuterAlt($localContext, 7);
		            	$this->setState(328);
		            	$this->match(self::LBRACKET);
		            	$this->setState(330);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
		            		$this->setState(329);
		            		$this->recursiveExpression(0);
		            	}
		            	$this->setState(332);
		            	$this->match(self::RBRACKET);
		            	$this->setState(333);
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
			$startState = 54;
			$this->enterRecursionRule($localContext, 54, self::RULE_expression, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(391);
				$this->errorHandler->sync($this);

				switch ($this->getInterpreter()->adaptivePredict($this->input, 42, $this->ctx)) {
					case 1:
					    $localContext = new Context\AddressOfExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;

					    $this->setState(337);
					    $this->match(self::AMPERSAND);
					    $this->setState(338);
					    $this->recursiveExpression(21);
					break;

					case 2:
					    $localContext = new Context\DereferenceExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(339);
					    $this->match(self::MUL);
					    $this->setState(340);
					    $this->recursiveExpression(20);
					break;

					case 3:
					    $localContext = new Context\ExprUnaryContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(341);
					    $this->match(self::MINUS);
					    $this->setState(342);
					    $this->recursiveExpression(19);
					break;

					case 4:
					    $localContext = new Context\ExprUnaryContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(343);
					    $this->match(self::NOT);
					    $this->setState(344);
					    $this->recursiveExpression(18);
					break;

					case 5:
					    $localContext = new Context\ExprParenContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(345);
					    $this->match(self::LPAREN);
					    $this->setState(346);
					    $this->recursiveExpression(0);
					    $this->setState(347);
					    $this->match(self::RPAREN);
					break;

					case 6:
					    $localContext = new Context\CallExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(349);
					    $this->call();
					break;

					case 7:
					    $localContext = new Context\InstantiateStructExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(350);
					    $this->match(self::ID);
					    $this->setState(351);
					    $this->match(self::LBRACE);
					    $this->setState(353);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
					    	$this->setState(352);
					    	$this->expressionList();
					    }
					    $this->setState(355);
					    $this->match(self::RBRACE);
					break;

					case 8:
					    $localContext = new Context\ArrayLiteralExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(356);
					    $this->match(self::LBRACKET);
					    $this->setState(358);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
					    	$this->setState(357);
					    	$this->recursiveExpression(0);
					    }
					    $this->setState(360);
					    $this->match(self::RBRACKET);
					    $this->setState(361);
					    $this->type();
					    $this->setState(362);
					    $this->match(self::LBRACE);
					    $this->setState(364);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
					    	$this->setState(363);
					    	$this->expressionList();
					    }
					    $this->setState(366);
					    $this->match(self::RBRACE);
					break;

					case 9:
					    $localContext = new Context\ImplicitArrayLiteralExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(368);
					    $this->match(self::LBRACE);
					    $this->setState(370);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if ((((($_la - 20)) & ~0x3f) === 0 && ((1 << ($_la - 20)) & 1112886162260103) !== 0)) {
					    	$this->setState(369);
					    	$this->expressionList();
					    }
					    $this->setState(372);
					    $this->match(self::RBRACE);
					break;

					case 10:
					    $localContext = new Context\BuiltinNowExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(373);
					    $this->match(self::KW_NOW);
					    $this->setState(374);
					    $this->match(self::LPAREN);
					    $this->setState(375);
					    $this->match(self::RPAREN);
					break;

					case 11:
					    $localContext = new Context\BuiltinSubstrExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(376);
					    $this->match(self::KW_SUBSTR);
					    $this->setState(377);
					    $this->match(self::LPAREN);
					    $this->setState(378);
					    $this->recursiveExpression(0);
					    $this->setState(379);
					    $this->match(self::COMMA);
					    $this->setState(380);
					    $this->recursiveExpression(0);
					    $this->setState(381);
					    $this->match(self::COMMA);
					    $this->setState(382);
					    $this->recursiveExpression(0);
					    $this->setState(383);
					    $this->match(self::RPAREN);
					break;

					case 12:
					    $localContext = new Context\BuiltinTypeofExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(385);
					    $this->match(self::KW_TYPEOF);
					    $this->setState(386);
					    $this->match(self::LPAREN);
					    $this->setState(387);
					    $this->recursiveExpression(0);
					    $this->setState(388);
					    $this->match(self::RPAREN);
					break;

					case 13:
					    $localContext = new Context\ExprAtomContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(390);
					    $this->atom();
					break;
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(438);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 44, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(436);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 43, $this->ctx)) {
							case 1:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(393);

							    if (!($this->precpred($this->ctx, 17))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 17)");
							    }
							    $this->setState(394);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 30786325577728) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(395);
							    $this->recursiveExpression(18);
							break;

							case 2:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(396);

							    if (!($this->precpred($this->ctx, 16))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 16)");
							    }
							    $this->setState(397);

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
							    $this->setState(398);
							    $this->recursiveExpression(17);
							break;

							case 3:
							    $localContext = new Context\ExprRelationalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(399);

							    if (!($this->precpred($this->ctx, 15))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 15)");
							    }
							    $this->setState(400);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 2111062325329920) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(401);
							    $this->recursiveExpression(16);
							break;

							case 4:
							    $localContext = new Context\ExprRelationalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(402);

							    if (!($this->precpred($this->ctx, 14))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 14)");
							    }
							    $this->setState(403);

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
							    $this->setState(404);
							    $this->recursiveExpression(15);
							break;

							case 5:
							    $localContext = new Context\ExprLogicalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(405);

							    if (!($this->precpred($this->ctx, 11))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 11)");
							    }
							    $this->setState(406);
							    $this->match(self::AND);
							    $this->setState(407);
							    $this->recursiveExpression(12);
							break;

							case 6:
							    $localContext = new Context\ExprLogicalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(408);

							    if (!($this->precpred($this->ctx, 10))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 10)");
							    }
							    $this->setState(409);
							    $this->match(self::OR);
							    $this->setState(410);
							    $this->recursiveExpression(11);
							break;

							case 7:
							    $localContext = new Context\AccessArrayExprContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(411);

							    if (!($this->precpred($this->ctx, 23))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 23)");
							    }
							    $this->setState(412);
							    $this->match(self::LBRACKET);
							    $this->setState(413);
							    $this->recursiveExpression(0);
							    $this->setState(414);
							    $this->match(self::RBRACKET);
							break;

							case 8:
							    $localContext = new Context\AccessStructExprContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(416);

							    if (!($this->precpred($this->ctx, 22))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 22)");
							    }
							    $this->setState(417);
							    $this->match(self::DOT);
							    $this->setState(418);
							    $this->match(self::ID);
							break;

							case 9:
							    $localContext = new Context\ExprRangeInContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(419);

							    if (!($this->precpred($this->ctx, 13))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 13)");
							    }
							    $this->setState(420);
							    $this->match(self::KW_IN);
							    $this->setState(421);
							    $this->match(self::LBRACKET);
							    $this->setState(422);
							    $this->recursiveExpression(0);
							    $this->setState(423);
							    $this->match(self::DOTDOT);
							    $this->setState(424);
							    $this->recursiveExpression(0);
							    $this->setState(425);
							    $this->match(self::RBRACKET);
							break;

							case 10:
							    $localContext = new Context\ExpreRangeNotInContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(427);

							    if (!($this->precpred($this->ctx, 12))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 12)");
							    }
							    $this->setState(428);
							    $this->match(self::KW_NOT);
							    $this->setState(429);
							    $this->match(self::KW_IN);
							    $this->setState(430);
							    $this->match(self::LBRACKET);
							    $this->setState(431);
							    $this->recursiveExpression(0);
							    $this->setState(432);
							    $this->match(self::DOTDOT);
							    $this->setState(433);
							    $this->recursiveExpression(0);
							    $this->setState(434);
							    $this->match(self::RBRACKET);
							break;
						} 
					}

					$this->setState(440);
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

		    $this->enterRule($localContext, 56, self::RULE_atom);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(441);

		        $_la = $this->input->LA(1);

		        if (!((((($_la - 35)) & ~0x3f) === 0 && ((1 << ($_la - 35)) & 33822867457) !== 0))) {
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
					case 27:
						return $this->sempredExpression($localContext, $predicateIndex);

				default:
					return true;
				}
		}

		private function sempredExpression(?Context\ExpressionContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 0:
			        return $this->precpred($this->ctx, 17);

			    case 1:
			        return $this->precpred($this->ctx, 16);

			    case 2:
			        return $this->precpred($this->ctx, 15);

			    case 3:
			        return $this->precpred($this->ctx, 14);

			    case 4:
			        return $this->precpred($this->ctx, 11);

			    case 5:
			        return $this->precpred($this->ctx, 10);

			    case 6:
			        return $this->precpred($this->ctx, 23);

			    case 7:
			        return $this->precpred($this->ctx, 22);

			    case 8:
			        return $this->precpred($this->ctx, 13);

			    case 9:
			        return $this->precpred($this->ctx, 12);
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

	class RepeatInstContext extends InstructionContext
	{
		public function __construct(InstructionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function repeatStmt(): ?RepeatStmtContext
	    {
	    	return $this->getTypedRuleContext(RepeatStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRepeatInst($this);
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

	class RepeatStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_repeatStmt;
	    }

	    public function KW_REPEAT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_REPEAT, 0);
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
			    return $visitor->visitRepeatStmt($this);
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

	class ExprRangeInContext extends ExpressionContext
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

	    public function KW_IN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_IN, 0);
	    }

	    public function LBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACKET, 0);
	    }

	    public function DOTDOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DOTDOT, 0);
	    }

	    public function RBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACKET, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprRangeIn($this);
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

	class ExpreRangeNotInContext extends ExpressionContext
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

	    public function KW_NOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_NOT, 0);
	    }

	    public function KW_IN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_IN, 0);
	    }

	    public function LBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACKET, 0);
	    }

	    public function DOTDOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DOTDOT, 0);
	    }

	    public function RBRACKET(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACKET, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExpreRangeNotIn($this);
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