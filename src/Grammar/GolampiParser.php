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
               DECL_SHORT = 23, DOT = 24, AMPERSAND = 25, PLUS = 26, MINUS = 27, 
               MUL = 28, DIV = 29, MOD = 30, EQ = 31, NEQ = 32, GT = 33, 
               LT = 34, GTE = 35, LTE = 36, AND = 37, OR = 38, NOT = 39, 
               ASSIGN = 40, LPAREN = 41, RPAREN = 42, LBRACE = 43, RBRACE = 44, 
               COMMA = 45, SEMI = 46, COLON = 47, LBRACKET = 48, RBRACKET = 49, 
               BOOL_LITERAL = 50, INT_LITERAL = 51, FLOAT_LITERAL = 52, 
               STRING_LITERAL = 53, ID = 54, WS = 55, COMMENT = 56, BLOCK_COMMENT = 57;

		public const RULE_start = 0, RULE_structField = 1, RULE_instruction = 2, 
               RULE_block = 3, RULE_varDeclaration = 4, RULE_printStmt = 5, 
               RULE_assignment = 6, RULE_ifStmt = 7, RULE_forStmt = 8, RULE_transferStmt = 9, 
               RULE_typeList = 10, RULE_funcDeclaration = 11, RULE_params = 12, 
               RULE_param = 13, RULE_call = 14, RULE_returnStmt = 15, RULE_callStmt = 16, 
               RULE_idList = 17, RULE_expressionList = 18, RULE_type = 19, 
               RULE_expression = 20, RULE_atom = 21;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'start', 'structField', 'instruction', 'block', 'varDeclaration', 'printStmt', 
			'assignment', 'ifStmt', 'forStmt', 'transferStmt', 'typeList', 'funcDeclaration', 
			'params', 'param', 'call', 'returnStmt', 'callStmt', 'idList', 'expressionList', 
			'type', 'expression', 'atom'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, "'var'", null, "'float32'", "'bool'", "'string'", "'rune'", 
		    "'fmt.Print'", "'fmt.Println'", "'if'", "'else'", "'for'", "'break'", 
		    "'continue'", "'func'", "'return'", "'array'", "'struct'", "'type'", 
		    "'const'", "'now'", "'substr'", "'typeof'", "':='", "'.'", "'&'", 
		    "'+'", "'-'", "'*'", "'/'", "'%'", "'=='", "'!='", "'>'", "'<'", "'>='", 
		    "'<='", "'&&'", "'||'", "'!'", "'='", "'('", "')'", "'{'", "'}'", 
		    "','", "';'", "':'", "'['", "']'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, "KW_VAR", "KW_INT", "KW_FLOAT", "KW_BOOL", "KW_STRING", "KW_RUNE", 
		    "KW_PRINT", "KW_PRINTLN", "KW_IF", "KW_ELSE", "KW_FOR", "KW_BREAK", 
		    "KW_CONTINUE", "KW_FUNC", "KW_RETURN", "KW_ARRAY", "KW_STRUCT", "KW_TYPE", 
		    "KW_CONST", "KW_NOW", "KW_SUBSTR", "KW_TYPEOF", "DECL_SHORT", "DOT", 
		    "AMPERSAND", "PLUS", "MINUS", "MUL", "DIV", "MOD", "EQ", "NEQ", "GT", 
		    "LT", "GTE", "LTE", "AND", "OR", "NOT", "ASSIGN", "LPAREN", "RPAREN", 
		    "LBRACE", "RBRACE", "COMMA", "SEMI", "COLON", "LBRACKET", "RBRACKET", 
		    "BOOL_LITERAL", "INT_LITERAL", "FLOAT_LITERAL", "STRING_LITERAL", 
		    "ID", "WS", "COMMENT", "BLOCK_COMMENT"
		];

		private const SERIALIZED_ATN =
			[4, 1, 57, 329, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 2, 15, 7, 15, 2, 16, 7, 16, 2, 17, 7, 17, 2, 18, 7, 18, 2, 19, 
		    7, 19, 2, 20, 7, 20, 2, 21, 7, 21, 1, 0, 4, 0, 46, 8, 0, 11, 0, 12, 
		    0, 47, 1, 0, 1, 0, 1, 1, 1, 1, 1, 1, 3, 1, 55, 8, 1, 1, 2, 1, 2, 1, 
		    2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 64, 8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 
		    1, 2, 4, 2, 71, 8, 2, 11, 2, 12, 2, 72, 1, 2, 1, 2, 1, 2, 3, 2, 78, 
		    8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 5, 2, 85, 8, 2, 10, 2, 12, 2, 
		    88, 9, 2, 1, 2, 1, 2, 1, 2, 1, 2, 4, 2, 94, 8, 2, 11, 2, 12, 2, 95, 
		    1, 2, 1, 2, 1, 2, 3, 2, 101, 8, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 
		    2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 117, 8, 2, 
		    1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 123, 8, 2, 3, 2, 125, 8, 2, 1, 3, 1, 
		    3, 5, 3, 129, 8, 3, 10, 3, 12, 3, 132, 9, 3, 1, 3, 1, 3, 1, 4, 1, 
		    4, 1, 4, 1, 4, 1, 4, 3, 4, 141, 8, 4, 1, 4, 3, 4, 144, 8, 4, 1, 5, 
		    1, 5, 1, 5, 3, 5, 149, 8, 5, 1, 5, 1, 5, 3, 5, 153, 8, 5, 1, 6, 1, 
		    6, 1, 6, 1, 6, 3, 6, 159, 8, 6, 1, 7, 1, 7, 1, 7, 1, 7, 1, 7, 3, 7, 
		    166, 8, 7, 1, 8, 1, 8, 1, 8, 1, 8, 1, 8, 1, 8, 1, 8, 1, 9, 1, 9, 1, 
		    9, 1, 10, 1, 10, 1, 10, 5, 10, 181, 8, 10, 10, 10, 12, 10, 184, 9, 
		    10, 1, 11, 1, 11, 1, 11, 1, 11, 3, 11, 190, 8, 11, 1, 11, 1, 11, 3, 
		    11, 194, 8, 11, 1, 11, 1, 11, 1, 12, 1, 12, 1, 12, 5, 12, 201, 8, 
		    12, 10, 12, 12, 12, 204, 9, 12, 1, 13, 1, 13, 1, 13, 1, 14, 1, 14, 
		    1, 14, 3, 14, 212, 8, 14, 1, 14, 1, 14, 1, 15, 1, 15, 3, 15, 218, 
		    8, 15, 1, 15, 1, 15, 1, 16, 1, 16, 3, 16, 224, 8, 16, 1, 17, 1, 17, 
		    1, 17, 5, 17, 229, 8, 17, 10, 17, 12, 17, 232, 9, 17, 1, 18, 1, 18, 
		    1, 18, 5, 18, 237, 8, 18, 10, 18, 12, 18, 240, 9, 18, 1, 19, 1, 19, 
		    1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 
		    20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 
		    1, 20, 1, 20, 3, 20, 265, 8, 20, 1, 20, 1, 20, 1, 20, 3, 20, 270, 
		    8, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 
		    20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 
		    1, 20, 3, 20, 291, 8, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 
		    1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 
		    20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 
		    1, 20, 1, 20, 1, 20, 1, 20, 5, 20, 322, 8, 20, 10, 20, 12, 20, 325, 
		    9, 20, 1, 21, 1, 21, 1, 21, 0, 1, 40, 22, 0, 2, 4, 6, 8, 10, 12, 14, 
		    16, 18, 20, 22, 24, 26, 28, 30, 32, 34, 36, 38, 40, 42, 0, 8, 1, 0, 
		    7, 8, 1, 0, 12, 13, 3, 0, 2, 6, 16, 16, 54, 54, 1, 0, 28, 30, 1, 0, 
		    26, 27, 1, 0, 33, 36, 1, 0, 31, 32, 1, 0, 50, 54, 371, 0, 45, 1, 0, 
		    0, 0, 2, 51, 1, 0, 0, 0, 4, 124, 1, 0, 0, 0, 6, 126, 1, 0, 0, 0, 8, 
		    135, 1, 0, 0, 0, 10, 145, 1, 0, 0, 0, 12, 154, 1, 0, 0, 0, 14, 160, 
		    1, 0, 0, 0, 16, 167, 1, 0, 0, 0, 18, 174, 1, 0, 0, 0, 20, 177, 1, 
		    0, 0, 0, 22, 185, 1, 0, 0, 0, 24, 197, 1, 0, 0, 0, 26, 205, 1, 0, 
		    0, 0, 28, 208, 1, 0, 0, 0, 30, 215, 1, 0, 0, 0, 32, 221, 1, 0, 0, 
		    0, 34, 225, 1, 0, 0, 0, 36, 233, 1, 0, 0, 0, 38, 241, 1, 0, 0, 0, 
		    40, 290, 1, 0, 0, 0, 42, 326, 1, 0, 0, 0, 44, 46, 3, 4, 2, 0, 45, 
		    44, 1, 0, 0, 0, 46, 47, 1, 0, 0, 0, 47, 45, 1, 0, 0, 0, 47, 48, 1, 
		    0, 0, 0, 48, 49, 1, 0, 0, 0, 49, 50, 5, 0, 0, 1, 50, 1, 1, 0, 0, 0, 
		    51, 52, 5, 54, 0, 0, 52, 54, 3, 38, 19, 0, 53, 55, 5, 46, 0, 0, 54, 
		    53, 1, 0, 0, 0, 54, 55, 1, 0, 0, 0, 55, 3, 1, 0, 0, 0, 56, 125, 3, 
		    8, 4, 0, 57, 125, 3, 12, 6, 0, 58, 59, 5, 28, 0, 0, 59, 60, 3, 40, 
		    20, 0, 60, 61, 5, 40, 0, 0, 61, 63, 3, 40, 20, 0, 62, 64, 5, 46, 0, 
		    0, 63, 62, 1, 0, 0, 0, 63, 64, 1, 0, 0, 0, 64, 125, 1, 0, 0, 0, 65, 
		    70, 5, 54, 0, 0, 66, 67, 5, 48, 0, 0, 67, 68, 3, 40, 20, 0, 68, 69, 
		    5, 49, 0, 0, 69, 71, 1, 0, 0, 0, 70, 66, 1, 0, 0, 0, 71, 72, 1, 0, 
		    0, 0, 72, 70, 1, 0, 0, 0, 72, 73, 1, 0, 0, 0, 73, 74, 1, 0, 0, 0, 
		    74, 75, 5, 40, 0, 0, 75, 77, 3, 40, 20, 0, 76, 78, 5, 46, 0, 0, 77, 
		    76, 1, 0, 0, 0, 77, 78, 1, 0, 0, 0, 78, 125, 1, 0, 0, 0, 79, 80, 5, 
		    18, 0, 0, 80, 81, 5, 54, 0, 0, 81, 82, 5, 17, 0, 0, 82, 86, 5, 43, 
		    0, 0, 83, 85, 3, 2, 1, 0, 84, 83, 1, 0, 0, 0, 85, 88, 1, 0, 0, 0, 
		    86, 84, 1, 0, 0, 0, 86, 87, 1, 0, 0, 0, 87, 89, 1, 0, 0, 0, 88, 86, 
		    1, 0, 0, 0, 89, 125, 5, 44, 0, 0, 90, 93, 5, 54, 0, 0, 91, 92, 5, 
		    24, 0, 0, 92, 94, 5, 54, 0, 0, 93, 91, 1, 0, 0, 0, 94, 95, 1, 0, 0, 
		    0, 95, 93, 1, 0, 0, 0, 95, 96, 1, 0, 0, 0, 96, 97, 1, 0, 0, 0, 97, 
		    98, 5, 40, 0, 0, 98, 100, 3, 40, 20, 0, 99, 101, 5, 46, 0, 0, 100, 
		    99, 1, 0, 0, 0, 100, 101, 1, 0, 0, 0, 101, 125, 1, 0, 0, 0, 102, 125, 
		    3, 10, 5, 0, 103, 125, 3, 14, 7, 0, 104, 125, 3, 16, 8, 0, 105, 125, 
		    3, 18, 9, 0, 106, 125, 3, 22, 11, 0, 107, 125, 3, 30, 15, 0, 108, 
		    125, 3, 32, 16, 0, 109, 125, 3, 6, 3, 0, 110, 111, 5, 19, 0, 0, 111, 
		    112, 5, 54, 0, 0, 112, 113, 3, 38, 19, 0, 113, 114, 5, 40, 0, 0, 114, 
		    116, 3, 40, 20, 0, 115, 117, 5, 46, 0, 0, 116, 115, 1, 0, 0, 0, 116, 
		    117, 1, 0, 0, 0, 117, 125, 1, 0, 0, 0, 118, 119, 3, 34, 17, 0, 119, 
		    120, 5, 23, 0, 0, 120, 122, 3, 36, 18, 0, 121, 123, 5, 46, 0, 0, 122, 
		    121, 1, 0, 0, 0, 122, 123, 1, 0, 0, 0, 123, 125, 1, 0, 0, 0, 124, 
		    56, 1, 0, 0, 0, 124, 57, 1, 0, 0, 0, 124, 58, 1, 0, 0, 0, 124, 65, 
		    1, 0, 0, 0, 124, 79, 1, 0, 0, 0, 124, 90, 1, 0, 0, 0, 124, 102, 1, 
		    0, 0, 0, 124, 103, 1, 0, 0, 0, 124, 104, 1, 0, 0, 0, 124, 105, 1, 
		    0, 0, 0, 124, 106, 1, 0, 0, 0, 124, 107, 1, 0, 0, 0, 124, 108, 1, 
		    0, 0, 0, 124, 109, 1, 0, 0, 0, 124, 110, 1, 0, 0, 0, 124, 118, 1, 
		    0, 0, 0, 125, 5, 1, 0, 0, 0, 126, 130, 5, 43, 0, 0, 127, 129, 3, 4, 
		    2, 0, 128, 127, 1, 0, 0, 0, 129, 132, 1, 0, 0, 0, 130, 128, 1, 0, 
		    0, 0, 130, 131, 1, 0, 0, 0, 131, 133, 1, 0, 0, 0, 132, 130, 1, 0, 
		    0, 0, 133, 134, 5, 44, 0, 0, 134, 7, 1, 0, 0, 0, 135, 136, 5, 1, 0, 
		    0, 136, 137, 3, 34, 17, 0, 137, 140, 3, 38, 19, 0, 138, 139, 5, 40, 
		    0, 0, 139, 141, 3, 36, 18, 0, 140, 138, 1, 0, 0, 0, 140, 141, 1, 0, 
		    0, 0, 141, 143, 1, 0, 0, 0, 142, 144, 5, 46, 0, 0, 143, 142, 1, 0, 
		    0, 0, 143, 144, 1, 0, 0, 0, 144, 9, 1, 0, 0, 0, 145, 146, 7, 0, 0, 
		    0, 146, 148, 5, 41, 0, 0, 147, 149, 3, 36, 18, 0, 148, 147, 1, 0, 
		    0, 0, 148, 149, 1, 0, 0, 0, 149, 150, 1, 0, 0, 0, 150, 152, 5, 42, 
		    0, 0, 151, 153, 5, 46, 0, 0, 152, 151, 1, 0, 0, 0, 152, 153, 1, 0, 
		    0, 0, 153, 11, 1, 0, 0, 0, 154, 155, 5, 54, 0, 0, 155, 156, 5, 40, 
		    0, 0, 156, 158, 3, 40, 20, 0, 157, 159, 5, 46, 0, 0, 158, 157, 1, 
		    0, 0, 0, 158, 159, 1, 0, 0, 0, 159, 13, 1, 0, 0, 0, 160, 161, 5, 9, 
		    0, 0, 161, 162, 3, 40, 20, 0, 162, 165, 3, 6, 3, 0, 163, 164, 5, 10, 
		    0, 0, 164, 166, 3, 6, 3, 0, 165, 163, 1, 0, 0, 0, 165, 166, 1, 0, 
		    0, 0, 166, 15, 1, 0, 0, 0, 167, 168, 5, 11, 0, 0, 168, 169, 3, 12, 
		    6, 0, 169, 170, 3, 40, 20, 0, 170, 171, 5, 46, 0, 0, 171, 172, 3, 
		    12, 6, 0, 172, 173, 3, 6, 3, 0, 173, 17, 1, 0, 0, 0, 174, 175, 7, 
		    1, 0, 0, 175, 176, 5, 46, 0, 0, 176, 19, 1, 0, 0, 0, 177, 182, 3, 
		    38, 19, 0, 178, 179, 5, 45, 0, 0, 179, 181, 3, 38, 19, 0, 180, 178, 
		    1, 0, 0, 0, 181, 184, 1, 0, 0, 0, 182, 180, 1, 0, 0, 0, 182, 183, 
		    1, 0, 0, 0, 183, 21, 1, 0, 0, 0, 184, 182, 1, 0, 0, 0, 185, 186, 5, 
		    14, 0, 0, 186, 187, 5, 54, 0, 0, 187, 189, 5, 41, 0, 0, 188, 190, 
		    3, 24, 12, 0, 189, 188, 1, 0, 0, 0, 189, 190, 1, 0, 0, 0, 190, 191, 
		    1, 0, 0, 0, 191, 193, 5, 42, 0, 0, 192, 194, 3, 20, 10, 0, 193, 192, 
		    1, 0, 0, 0, 193, 194, 1, 0, 0, 0, 194, 195, 1, 0, 0, 0, 195, 196, 
		    3, 6, 3, 0, 196, 23, 1, 0, 0, 0, 197, 202, 3, 26, 13, 0, 198, 199, 
		    5, 45, 0, 0, 199, 201, 3, 26, 13, 0, 200, 198, 1, 0, 0, 0, 201, 204, 
		    1, 0, 0, 0, 202, 200, 1, 0, 0, 0, 202, 203, 1, 0, 0, 0, 203, 25, 1, 
		    0, 0, 0, 204, 202, 1, 0, 0, 0, 205, 206, 5, 54, 0, 0, 206, 207, 3, 
		    38, 19, 0, 207, 27, 1, 0, 0, 0, 208, 209, 5, 54, 0, 0, 209, 211, 5, 
		    41, 0, 0, 210, 212, 3, 36, 18, 0, 211, 210, 1, 0, 0, 0, 211, 212, 
		    1, 0, 0, 0, 212, 213, 1, 0, 0, 0, 213, 214, 5, 42, 0, 0, 214, 29, 
		    1, 0, 0, 0, 215, 217, 5, 15, 0, 0, 216, 218, 3, 36, 18, 0, 217, 216, 
		    1, 0, 0, 0, 217, 218, 1, 0, 0, 0, 218, 219, 1, 0, 0, 0, 219, 220, 
		    5, 46, 0, 0, 220, 31, 1, 0, 0, 0, 221, 223, 3, 28, 14, 0, 222, 224, 
		    5, 46, 0, 0, 223, 222, 1, 0, 0, 0, 223, 224, 1, 0, 0, 0, 224, 33, 
		    1, 0, 0, 0, 225, 230, 5, 54, 0, 0, 226, 227, 5, 45, 0, 0, 227, 229, 
		    5, 54, 0, 0, 228, 226, 1, 0, 0, 0, 229, 232, 1, 0, 0, 0, 230, 228, 
		    1, 0, 0, 0, 230, 231, 1, 0, 0, 0, 231, 35, 1, 0, 0, 0, 232, 230, 1, 
		    0, 0, 0, 233, 238, 3, 40, 20, 0, 234, 235, 5, 45, 0, 0, 235, 237, 
		    3, 40, 20, 0, 236, 234, 1, 0, 0, 0, 237, 240, 1, 0, 0, 0, 238, 236, 
		    1, 0, 0, 0, 238, 239, 1, 0, 0, 0, 239, 37, 1, 0, 0, 0, 240, 238, 1, 
		    0, 0, 0, 241, 242, 7, 2, 0, 0, 242, 39, 1, 0, 0, 0, 243, 244, 6, 20, 
		    -1, 0, 244, 245, 5, 41, 0, 0, 245, 246, 3, 40, 20, 0, 246, 247, 5, 
		    42, 0, 0, 247, 291, 1, 0, 0, 0, 248, 249, 5, 27, 0, 0, 249, 291, 3, 
		    40, 20, 22, 250, 251, 5, 39, 0, 0, 251, 291, 3, 40, 20, 21, 252, 291, 
		    3, 28, 14, 0, 253, 254, 5, 25, 0, 0, 254, 291, 3, 40, 20, 11, 255, 
		    256, 5, 28, 0, 0, 256, 291, 3, 40, 20, 10, 257, 258, 5, 27, 0, 0, 
		    258, 291, 3, 40, 20, 9, 259, 260, 5, 39, 0, 0, 260, 291, 3, 40, 20, 
		    8, 261, 262, 5, 54, 0, 0, 262, 264, 5, 43, 0, 0, 263, 265, 3, 36, 
		    18, 0, 264, 263, 1, 0, 0, 0, 264, 265, 1, 0, 0, 0, 265, 266, 1, 0, 
		    0, 0, 266, 291, 5, 44, 0, 0, 267, 269, 5, 48, 0, 0, 268, 270, 3, 36, 
		    18, 0, 269, 268, 1, 0, 0, 0, 269, 270, 1, 0, 0, 0, 270, 271, 1, 0, 
		    0, 0, 271, 291, 5, 49, 0, 0, 272, 273, 5, 20, 0, 0, 273, 274, 5, 41, 
		    0, 0, 274, 291, 5, 42, 0, 0, 275, 276, 5, 21, 0, 0, 276, 277, 5, 41, 
		    0, 0, 277, 278, 3, 40, 20, 0, 278, 279, 5, 45, 0, 0, 279, 280, 3, 
		    40, 20, 0, 280, 281, 5, 45, 0, 0, 281, 282, 3, 40, 20, 0, 282, 283, 
		    5, 42, 0, 0, 283, 291, 1, 0, 0, 0, 284, 285, 5, 22, 0, 0, 285, 286, 
		    5, 41, 0, 0, 286, 287, 3, 40, 20, 0, 287, 288, 5, 42, 0, 0, 288, 291, 
		    1, 0, 0, 0, 289, 291, 3, 42, 21, 0, 290, 243, 1, 0, 0, 0, 290, 248, 
		    1, 0, 0, 0, 290, 250, 1, 0, 0, 0, 290, 252, 1, 0, 0, 0, 290, 253, 
		    1, 0, 0, 0, 290, 255, 1, 0, 0, 0, 290, 257, 1, 0, 0, 0, 290, 259, 
		    1, 0, 0, 0, 290, 261, 1, 0, 0, 0, 290, 267, 1, 0, 0, 0, 290, 272, 
		    1, 0, 0, 0, 290, 275, 1, 0, 0, 0, 290, 284, 1, 0, 0, 0, 290, 289, 
		    1, 0, 0, 0, 291, 323, 1, 0, 0, 0, 292, 293, 10, 20, 0, 0, 293, 294, 
		    7, 3, 0, 0, 294, 322, 3, 40, 20, 21, 295, 296, 10, 19, 0, 0, 296, 
		    297, 7, 4, 0, 0, 297, 322, 3, 40, 20, 20, 298, 299, 10, 18, 0, 0, 
		    299, 300, 7, 5, 0, 0, 300, 322, 3, 40, 20, 19, 301, 302, 10, 17, 0, 
		    0, 302, 303, 7, 6, 0, 0, 303, 322, 3, 40, 20, 18, 304, 305, 10, 16, 
		    0, 0, 305, 306, 5, 37, 0, 0, 306, 322, 3, 40, 20, 17, 307, 308, 10, 
		    15, 0, 0, 308, 309, 5, 38, 0, 0, 309, 322, 3, 40, 20, 16, 310, 311, 
		    10, 7, 0, 0, 311, 312, 7, 3, 0, 0, 312, 322, 3, 40, 20, 8, 313, 314, 
		    10, 13, 0, 0, 314, 315, 5, 48, 0, 0, 315, 316, 3, 40, 20, 0, 316, 
		    317, 5, 49, 0, 0, 317, 322, 1, 0, 0, 0, 318, 319, 10, 12, 0, 0, 319, 
		    320, 5, 24, 0, 0, 320, 322, 5, 54, 0, 0, 321, 292, 1, 0, 0, 0, 321, 
		    295, 1, 0, 0, 0, 321, 298, 1, 0, 0, 0, 321, 301, 1, 0, 0, 0, 321, 
		    304, 1, 0, 0, 0, 321, 307, 1, 0, 0, 0, 321, 310, 1, 0, 0, 0, 321, 
		    313, 1, 0, 0, 0, 321, 318, 1, 0, 0, 0, 322, 325, 1, 0, 0, 0, 323, 
		    321, 1, 0, 0, 0, 323, 324, 1, 0, 0, 0, 324, 41, 1, 0, 0, 0, 325, 323, 
		    1, 0, 0, 0, 326, 327, 7, 7, 0, 0, 327, 43, 1, 0, 0, 0, 32, 47, 54, 
		    63, 72, 77, 86, 95, 100, 116, 122, 124, 130, 140, 143, 148, 152, 158, 
		    165, 182, 189, 193, 202, 211, 217, 223, 230, 238, 264, 269, 290, 321, 
		    323];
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
		        $this->setState(45); 
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        do {
		        	$this->setState(44);
		        	$this->instruction();
		        	$this->setState(47); 
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        } while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 18023194871790466) !== 0));
		        $this->setState(49);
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
		        $this->setState(51);
		        $this->match(self::ID);
		        $this->setState(52);
		        $this->type();
		        $this->setState(54);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(53);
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
		        $this->setState(124);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 10, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\VarDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(56);
		        	    $this->varDeclaration();
		        	break;

		        	case 2:
		        	    $localContext = new Context\AssignInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(57);
		        	    $this->assignment();
		        	break;

		        	case 3:
		        	    $localContext = new Context\AssignPointerInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(58);
		        	    $this->match(self::MUL);
		        	    $this->setState(59);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(60);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(61);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(63);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(62);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 4:
		        	    $localContext = new Context\AssignArrayInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(65);
		        	    $this->match(self::ID);
		        	    $this->setState(70); 
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    do {
		        	    	$this->setState(66);
		        	    	$this->match(self::LBRACKET);
		        	    	$this->setState(67);
		        	    	$localContext->expression = $this->recursiveExpression(0);
		        	    	$localContext->indexes[] = $localContext->expression;
		        	    	$this->setState(68);
		        	    	$this->match(self::RBRACKET);
		        	    	$this->setState(72); 
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    } while ($_la === self::LBRACKET);
		        	    $this->setState(74);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(75);
		        	    $localContext->val = $this->recursiveExpression(0);
		        	    $this->setState(77);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(76);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 5:
		        	    $localContext = new Context\StructDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(79);
		        	    $this->match(self::KW_TYPE);
		        	    $this->setState(80);
		        	    $this->match(self::ID);
		        	    $this->setState(81);
		        	    $this->match(self::KW_STRUCT);
		        	    $this->setState(82);
		        	    $this->match(self::LBRACE);
		        	    $this->setState(86);
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    while ($_la === self::ID) {
		        	    	$this->setState(83);
		        	    	$this->structField();
		        	    	$this->setState(88);
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    }
		        	    $this->setState(89);
		        	    $this->match(self::RBRACE);
		        	break;

		        	case 6:
		        	    $localContext = new Context\AssignStructInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(90);
		        	    $this->match(self::ID);
		        	    $this->setState(93); 
		        	    $this->errorHandler->sync($this);

		        	    $_la = $this->input->LA(1);
		        	    do {
		        	    	$this->setState(91);
		        	    	$this->match(self::DOT);
		        	    	$this->setState(92);
		        	    	$this->match(self::ID);
		        	    	$this->setState(95); 
		        	    	$this->errorHandler->sync($this);
		        	    	$_la = $this->input->LA(1);
		        	    } while ($_la === self::DOT);
		        	    $this->setState(97);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(98);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(100);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(99);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 7:
		        	    $localContext = new Context\PrintInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(102);
		        	    $this->printStmt();
		        	break;

		        	case 8:
		        	    $localContext = new Context\IfInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(103);
		        	    $this->ifStmt();
		        	break;

		        	case 9:
		        	    $localContext = new Context\ForInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 9);
		        	    $this->setState(104);
		        	    $this->forStmt();
		        	break;

		        	case 10:
		        	    $localContext = new Context\TransferInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 10);
		        	    $this->setState(105);
		        	    $this->transferStmt();
		        	break;

		        	case 11:
		        	    $localContext = new Context\FuncDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 11);
		        	    $this->setState(106);
		        	    $this->funcDeclaration();
		        	break;

		        	case 12:
		        	    $localContext = new Context\ReturnInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 12);
		        	    $this->setState(107);
		        	    $this->returnStmt();
		        	break;

		        	case 13:
		        	    $localContext = new Context\CallInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 13);
		        	    $this->setState(108);
		        	    $this->callStmt();
		        	break;

		        	case 14:
		        	    $localContext = new Context\BlockInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 14);
		        	    $this->setState(109);
		        	    $this->block();
		        	break;

		        	case 15:
		        	    $localContext = new Context\ConstDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 15);
		        	    $this->setState(110);
		        	    $this->match(self::KW_CONST);
		        	    $this->setState(111);
		        	    $this->match(self::ID);
		        	    $this->setState(112);
		        	    $this->type();
		        	    $this->setState(113);
		        	    $this->match(self::ASSIGN);
		        	    $this->setState(114);
		        	    $this->recursiveExpression(0);
		        	    $this->setState(116);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(115);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 16:
		        	    $localContext = new Context\ShortDeclInstContext($localContext);
		        	    $this->enterOuterAlt($localContext, 16);
		        	    $this->setState(118);
		        	    $this->idList();
		        	    $this->setState(119);
		        	    $this->match(self::DECL_SHORT);
		        	    $this->setState(120);
		        	    $this->expressionList();
		        	    $this->setState(122);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(121);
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
		        $this->setState(126);
		        $this->match(self::LBRACE);
		        $this->setState(130);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 18023194871790466) !== 0)) {
		        	$this->setState(127);
		        	$this->instruction();
		        	$this->setState(132);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(133);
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
		        $this->setState(135);
		        $this->match(self::KW_VAR);
		        $this->setState(136);
		        $this->idList();
		        $this->setState(137);
		        $this->type();
		        $this->setState(140);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ASSIGN) {
		        	$this->setState(138);
		        	$this->match(self::ASSIGN);
		        	$this->setState(139);
		        	$this->expressionList();
		        }
		        $this->setState(143);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(142);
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
		public function printStmt(): Context\PrintStmtContext
		{
		    $localContext = new Context\PrintStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 10, self::RULE_printStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(145);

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
		        $this->setState(146);
		        $this->match(self::LPAREN);
		        $this->setState(148);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 35187121311449088) !== 0)) {
		        	$this->setState(147);
		        	$this->expressionList();
		        }
		        $this->setState(150);
		        $this->match(self::RPAREN);
		        $this->setState(152);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(151);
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

		    $this->enterRule($localContext, 12, self::RULE_assignment);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(154);
		        $this->match(self::ID);
		        $this->setState(155);
		        $this->match(self::ASSIGN);
		        $this->setState(156);
		        $this->recursiveExpression(0);
		        $this->setState(158);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(157);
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
		public function ifStmt(): Context\IfStmtContext
		{
		    $localContext = new Context\IfStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 14, self::RULE_ifStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(160);
		        $this->match(self::KW_IF);
		        $this->setState(161);
		        $this->recursiveExpression(0);
		        $this->setState(162);
		        $this->block();
		        $this->setState(165);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::KW_ELSE) {
		        	$this->setState(163);
		        	$this->match(self::KW_ELSE);
		        	$this->setState(164);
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

		    $this->enterRule($localContext, 16, self::RULE_forStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(167);
		        $this->match(self::KW_FOR);
		        $this->setState(168);
		        $this->assignment();
		        $this->setState(169);
		        $this->recursiveExpression(0);
		        $this->setState(170);
		        $this->match(self::SEMI);
		        $this->setState(171);
		        $this->assignment();
		        $this->setState(172);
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
		public function transferStmt(): Context\TransferStmtContext
		{
		    $localContext = new Context\TransferStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 18, self::RULE_transferStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(174);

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
		        $this->setState(175);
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

		    $this->enterRule($localContext, 20, self::RULE_typeList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(177);
		        $this->type();
		        $this->setState(182);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(178);
		        	$this->match(self::COMMA);
		        	$this->setState(179);
		        	$this->type();
		        	$this->setState(184);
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

		    $this->enterRule($localContext, 22, self::RULE_funcDeclaration);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(185);
		        $this->match(self::KW_FUNC);
		        $this->setState(186);
		        $this->match(self::ID);
		        $this->setState(187);
		        $this->match(self::LPAREN);
		        $this->setState(189);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ID) {
		        	$this->setState(188);
		        	$this->params();
		        }
		        $this->setState(191);
		        $this->match(self::RPAREN);
		        $this->setState(193);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 18014398509547644) !== 0)) {
		        	$this->setState(192);
		        	$this->typeList();
		        }
		        $this->setState(195);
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

		    $this->enterRule($localContext, 24, self::RULE_params);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(197);
		        $this->param();
		        $this->setState(202);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(198);
		        	$this->match(self::COMMA);
		        	$this->setState(199);
		        	$this->param();
		        	$this->setState(204);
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

		    $this->enterRule($localContext, 26, self::RULE_param);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(205);
		        $this->match(self::ID);
		        $this->setState(206);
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

		    $this->enterRule($localContext, 28, self::RULE_call);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(208);
		        $this->match(self::ID);
		        $this->setState(209);
		        $this->match(self::LPAREN);
		        $this->setState(211);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 35187121311449088) !== 0)) {
		        	$this->setState(210);
		        	$this->expressionList();
		        }
		        $this->setState(213);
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

		    $this->enterRule($localContext, 30, self::RULE_returnStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(215);
		        $this->match(self::KW_RETURN);
		        $this->setState(217);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 35187121311449088) !== 0)) {
		        	$this->setState(216);
		        	$this->expressionList();
		        }
		        $this->setState(219);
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
		public function callStmt(): Context\CallStmtContext
		{
		    $localContext = new Context\CallStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 32, self::RULE_callStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(221);
		        $this->call();
		        $this->setState(223);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::SEMI) {
		        	$this->setState(222);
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

		    $this->enterRule($localContext, 34, self::RULE_idList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(225);
		        $this->match(self::ID);
		        $this->setState(230);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(226);
		        	$this->match(self::COMMA);
		        	$this->setState(227);
		        	$this->match(self::ID);
		        	$this->setState(232);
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

		    $this->enterRule($localContext, 36, self::RULE_expressionList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(233);
		        $this->recursiveExpression(0);
		        $this->setState(238);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(234);
		        	$this->match(self::COMMA);
		        	$this->setState(235);
		        	$this->recursiveExpression(0);
		        	$this->setState(240);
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

		    $this->enterRule($localContext, 38, self::RULE_type);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(241);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 18014398509547644) !== 0))) {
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
			$startState = 40;
			$this->enterRecursionRule($localContext, 40, self::RULE_expression, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(290);
				$this->errorHandler->sync($this);

				switch ($this->getInterpreter()->adaptivePredict($this->input, 29, $this->ctx)) {
					case 1:
					    $localContext = new Context\ExprParenContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;

					    $this->setState(244);
					    $this->match(self::LPAREN);
					    $this->setState(245);
					    $this->recursiveExpression(0);
					    $this->setState(246);
					    $this->match(self::RPAREN);
					break;

					case 2:
					    $localContext = new Context\ExprUnaryContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(248);
					    $this->match(self::MINUS);
					    $this->setState(249);
					    $this->recursiveExpression(22);
					break;

					case 3:
					    $localContext = new Context\ExprUnaryContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(250);
					    $this->match(self::NOT);
					    $this->setState(251);
					    $this->recursiveExpression(21);
					break;

					case 4:
					    $localContext = new Context\CallExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(252);
					    $this->call();
					break;

					case 5:
					    $localContext = new Context\AddressOfExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(253);
					    $this->match(self::AMPERSAND);
					    $this->setState(254);
					    $this->recursiveExpression(11);
					break;

					case 6:
					    $localContext = new Context\DereferenceExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(255);
					    $this->match(self::MUL);
					    $this->setState(256);
					    $this->recursiveExpression(10);
					break;

					case 7:
					    $localContext = new Context\ExprUnaryMinusContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(257);
					    $this->match(self::MINUS);
					    $this->setState(258);
					    $this->recursiveExpression(9);
					break;

					case 8:
					    $localContext = new Context\ExprNotContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(259);
					    $this->match(self::NOT);
					    $this->setState(260);
					    $this->recursiveExpression(8);
					break;

					case 9:
					    $localContext = new Context\InstantiateStructExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(261);
					    $this->match(self::ID);
					    $this->setState(262);
					    $this->match(self::LBRACE);
					    $this->setState(264);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 35187121311449088) !== 0)) {
					    	$this->setState(263);
					    	$this->expressionList();
					    }
					    $this->setState(266);
					    $this->match(self::RBRACE);
					break;

					case 10:
					    $localContext = new Context\ArrayLiteralExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(267);
					    $this->match(self::LBRACKET);
					    $this->setState(269);
					    $this->errorHandler->sync($this);
					    $_la = $this->input->LA(1);

					    if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 35187121311449088) !== 0)) {
					    	$this->setState(268);
					    	$this->expressionList();
					    }
					    $this->setState(271);
					    $this->match(self::RBRACKET);
					break;

					case 11:
					    $localContext = new Context\BuiltinNowExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(272);
					    $this->match(self::KW_NOW);
					    $this->setState(273);
					    $this->match(self::LPAREN);
					    $this->setState(274);
					    $this->match(self::RPAREN);
					break;

					case 12:
					    $localContext = new Context\BuiltinSubstrExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(275);
					    $this->match(self::KW_SUBSTR);
					    $this->setState(276);
					    $this->match(self::LPAREN);
					    $this->setState(277);
					    $this->recursiveExpression(0);
					    $this->setState(278);
					    $this->match(self::COMMA);
					    $this->setState(279);
					    $this->recursiveExpression(0);
					    $this->setState(280);
					    $this->match(self::COMMA);
					    $this->setState(281);
					    $this->recursiveExpression(0);
					    $this->setState(282);
					    $this->match(self::RPAREN);
					break;

					case 13:
					    $localContext = new Context\BuiltinTypeofExprContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(284);
					    $this->match(self::KW_TYPEOF);
					    $this->setState(285);
					    $this->match(self::LPAREN);
					    $this->setState(286);
					    $this->recursiveExpression(0);
					    $this->setState(287);
					    $this->match(self::RPAREN);
					break;

					case 14:
					    $localContext = new Context\ExprAtomContext($localContext);
					    $this->ctx = $localContext;
					    $previousContext = $localContext;
					    $this->setState(289);
					    $this->atom();
					break;
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(323);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(321);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 30, $this->ctx)) {
							case 1:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(292);

							    if (!($this->precpred($this->ctx, 20))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 20)");
							    }
							    $this->setState(293);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 1879048192) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(294);
							    $this->recursiveExpression(21);
							break;

							case 2:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(295);

							    if (!($this->precpred($this->ctx, 19))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 19)");
							    }
							    $this->setState(296);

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
							    $this->setState(297);
							    $this->recursiveExpression(20);
							break;

							case 3:
							    $localContext = new Context\ExprRelationalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(298);

							    if (!($this->precpred($this->ctx, 18))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 18)");
							    }
							    $this->setState(299);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 128849018880) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(300);
							    $this->recursiveExpression(19);
							break;

							case 4:
							    $localContext = new Context\ExprRelationalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(301);

							    if (!($this->precpred($this->ctx, 17))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 17)");
							    }
							    $this->setState(302);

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
							    $this->setState(303);
							    $this->recursiveExpression(18);
							break;

							case 5:
							    $localContext = new Context\ExprLogicalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(304);

							    if (!($this->precpred($this->ctx, 16))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 16)");
							    }
							    $this->setState(305);
							    $this->match(self::AND);
							    $this->setState(306);
							    $this->recursiveExpression(17);
							break;

							case 6:
							    $localContext = new Context\ExprLogicalContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(307);

							    if (!($this->precpred($this->ctx, 15))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 15)");
							    }
							    $this->setState(308);
							    $this->match(self::OR);
							    $this->setState(309);
							    $this->recursiveExpression(16);
							break;

							case 7:
							    $localContext = new Context\ExprArithmeticContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(310);

							    if (!($this->precpred($this->ctx, 7))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 7)");
							    }
							    $this->setState(311);

							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 1879048192) !== 0))) {
							    $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(312);
							    $this->recursiveExpression(8);
							break;

							case 8:
							    $localContext = new Context\AccessArrayExprContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(313);

							    if (!($this->precpred($this->ctx, 13))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 13)");
							    }
							    $this->setState(314);
							    $this->match(self::LBRACKET);
							    $this->setState(315);
							    $this->recursiveExpression(0);
							    $this->setState(316);
							    $this->match(self::RBRACKET);
							break;

							case 9:
							    $localContext = new Context\AccessStructExprContext(new Context\ExpressionContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expression);
							    $this->setState(318);

							    if (!($this->precpred($this->ctx, 12))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 12)");
							    }
							    $this->setState(319);
							    $this->match(self::DOT);
							    $this->setState(320);
							    $this->match(self::ID);
							break;
						} 
					}

					$this->setState(325);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx);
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

		    $this->enterRule($localContext, 42, self::RULE_atom);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(326);

		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 34902897112121344) !== 0))) {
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
					case 20:
						return $this->sempredExpression($localContext, $predicateIndex);

				default:
					return true;
				}
		}

		private function sempredExpression(?Context\ExpressionContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 0:
			        return $this->precpred($this->ctx, 20);

			    case 1:
			        return $this->precpred($this->ctx, 19);

			    case 2:
			        return $this->precpred($this->ctx, 18);

			    case 3:
			        return $this->precpred($this->ctx, 17);

			    case 4:
			        return $this->precpred($this->ctx, 16);

			    case 5:
			        return $this->precpred($this->ctx, 15);

			    case 6:
			        return $this->precpred($this->ctx, 7);

			    case 7:
			        return $this->precpred($this->ctx, 13);

			    case 8:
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

	    public function KW_FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_FOR, 0);
	    }

	    /**
	     * @return array<AssignmentContext>|AssignmentContext|null
	     */
	    public function assignment(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(AssignmentContext::class);
	    	}

	        return $this->getTypedRuleContext(AssignmentContext::class, $index);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForStmt($this);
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

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

	    public function params(): ?ParamsContext
	    {
	    	return $this->getTypedRuleContext(ParamsContext::class, 0);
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

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

	    public function expressionList(): ?ExpressionListContext
	    {
	    	return $this->getTypedRuleContext(ExpressionListContext::class, 0);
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

	    public function KW_ARRAY(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::KW_ARRAY, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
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

	class ExprNotContext extends ExpressionContext
	{
		public function __construct(ExpressionContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function NOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NOT, 0);
	    }

	    public function expression(): ?ExpressionContext
	    {
	    	return $this->getTypedRuleContext(ExpressionContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprNot($this);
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

	class ExprUnaryMinusContext extends ExpressionContext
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

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprUnaryMinus($this);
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