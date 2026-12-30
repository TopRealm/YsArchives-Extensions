<?php
if (!function_exists('wfLoadExtension')) {
    function wfLoadExtension($name, $path = null) {
        /// 伪定义，仅用于静态分析工具
    }
}

# 定义基础路径
$ysyExtensionsPath = "/www/wwwroot/mw-utils/YsArchives-Extensions";
$ysySettingsPath = "/www/wwwroot/mw-utils/YsArchives-Settings";

// A
wfLoadExtension( 'AccountInfo', "$ysyExtensionsPath/AccountInfo/extension.json" );

wfLoadExtension( 'AbuseFilter', "$ysyExtensionsPath/AbuseFilter/extension.json" );
$wgAbuseFilterEnableBlockedExternalDomain = true;

wfLoadExtension( 'AddImgTag', "$ysyExtensionsPath/AddImgTag/extension.json" );
$wgAddImgTagWhitelist = true;
$wgAddImgTagWhitelistDomainsList = ['*.afdian.com', '*.youshou.wiki', '*.zorua.top'];

wfLoadExtension( 'AdvancedSearch', "$ysyExtensionsPath/AdvancedSearch/extension.json" );
##$wgAdvancedSearchHighlighting = true;

wfLoadExtension( 'AJAXPoll', "$ysyExtensionsPath/AJAXPoll/extension.json" );

wfLoadExtension( 'AntiSpoof', "$ysyExtensionsPath/AntiSpoof/extension.json" );

wfLoadExtension( 'ArticleCreationWorkflow', "$ysyExtensionsPath/ArticleCreationWorkflow/extension.json" );
$wgArticleCreationLandingPage = '有兽档案馆:条目创建向导/navigate';

wfLoadExtension( 'ArticleMetaDescription', "$ysyExtensionsPath/ArticleMetaDescription/extension.json" );

wfLoadExtension( 'MW-Avatar-Next', "$ysyExtensionsPath/MW-Avatar-Next/extension.json" );
$wgDefaultAvatar = 'https://image.youshou.wiki/avatars/default/default.gif';
$wgMaxAvatarResolution = 512;
$wgAllowedAvatarRes = [ 64, 128, 256 ];
$wgDefaultAvatarRes = 256;
$wgAvatarEnableS3 = true;
require_once "$ysySettingsPath/AvatarS3Settings.php";

wfLoadExtension( 'AWS', "$ysyExtensionsPath/AWS/extension.json" );
require_once "$ysySettingsPath/AWSSettings.php";

// B
wfLoadExtension( 'BetaFeatures', "$ysyExtensionsPath/BetaFeatures/extension.json" );

// C
wfLoadExtension( 'CategoryTree', "$ysyExtensionsPath/CategoryTree/extension.json" );

wfLoadExtension( 'Chart', "$ysyExtensionsPath/Chart/extension.json" );
$wgChartServiceUrl = 'https://chart-renderer.qiuwen.net.cn/v1/chart/render';

wfLoadExtension( 'CheckUser', "$ysyExtensionsPath/CheckUser/extension.json" );

wfLoadExtension( 'CirrusSearch', "$ysyExtensionsPath/CirrusSearch/extension.json" );
/// CirrusSearch设置
$wgCirrusSearchClusters = [
    'default' => [
        [
            'host'   => '127.0.0.1',
            'port'   => 9200,
            'scheme' => 'http',
        ],
    ],
];
$wgSearchType = 'CirrusSearch';
$wgCirrusSearchUseCompletionSuggester = 'yes';
$wgCirrusSearchPhraseSuggestUseText = true;
$wgCirrusSearchPhraseSuggestUseOpeningText = true;
$wgCirrusSearchPrefixSearchStartsWithAnyWord = true;
$wgCirrusSearchMoreLikeThisAllowedFields = [
        'title',
        'text',
        'auxiliary_text',
        'opening_text',
        'headings',
        'all'
    ];

wfLoadExtension( 'Cite', "$ysyExtensionsPath/Cite/extension.json" );

wfLoadExtension( 'CiteThisPage', "$ysyExtensionsPath/CiteThisPage/extension.json" );

wfLoadExtension( 'Citoid', "$ysyExtensionsPath/Citoid/extension.json" );

wfLoadExtension( 'cldr', "$ysyExtensionsPath/cldr/extension.json" );

wfLoadExtension( 'CodeEditor', "$ysyExtensionsPath/CodeEditor/extension.json" );

wfLoadExtension( 'CodeMirror', "$ysyExtensionsPath/CodeMirror/extension.json" );

wfLoadExtension( 'CollapsibleSidebar', "$ysyExtensionsPath/CollapsibleSidebar/extension.json" );

wfLoadExtension( 'CommentStreams', "$ysyExtensionsPath/CommentStreams/extension.json" );
$wgCommentStreamsModeratorFastDelete = true;
$wgCommentStreamsEnableVoting = true;
$wgCommentStreamsSuppressLogsFromRCs = false;
$wgCommentStreamsAllowedNamespaces = [ 0, 2, 300 ];
$wgCommentStreamsTimeFormat = 'Y年m月d日 H:i';
$wgCommentStreamsEnableSearch = false;

wfLoadExtension( 'CommonsMetadata', "$ysyExtensionsPath/CommonsMetadata/extension.json" );

wfLoadExtension( 'ConfirmEdit', "$ysyExtensionsPath/ConfirmEdit/extension.json" );

require_once "$ysySettingsPath/CaptchaKeys.php";
$wgCaptchaTriggers['edit'] = true;
$wgCaptchaTriggers['create'] = true;
$wgCaptchaTriggers['createtalk'] = true;
$wgCaptchaTriggers['addurl'] = true;
$wgCaptchaTriggers['createaccount'] = true;
$wgCaptchaTriggers['badlogin'] = true;

wfLoadExtension( 'ContributionScores', "$ysyExtensionsPath/ContributionScores/extension.json" );
$wgContribScoreIgnoreBots = true;
$wgContribScoreIgnoreBlockedUsers = true;
$wgContribScoreIgnoreUsernames = [];
$wgContribScoresUseRealName = false;

wfLoadExtension( 'CookieWarning', "$ysyExtensionsPath/CookieWarning/extension.json" );
$wgCookieWarningEnabled = true;
$wgCookieWarningGeoIPLookup = 'js';

wfLoadExtension( 'CountDownClock', "$ysyExtensionsPath/CountDownClock/extension.json" );

wfLoadExtension( 'CreatedPagesList', "$ysyExtensionsPath/CreatedPagesList/extension.json" );

wfLoadExtension( 'CreateUserPage', "$ysyExtensionsPath/CreateUserPage/extension.json" );
$wgCreateUserPage_AutoCreateUser = 'New user page';
$wgCreateUserPage_PageContent ='{{用户页}}';

// D
wfLoadExtension( 'DarkMode', "$ysyExtensionsPath/DarkMode/extension.json" );

wfLoadExtension( 'DisableAccount', "$ysyExtensionsPath/DisableAccount/extension.json" );

wfLoadExtension( 'Disambiguator', "$ysyExtensionsPath/Disambiguator/extension.json" );

wfLoadExtension( 'DiscussionTools', "$ysyExtensionsPath/DiscussionTools/extension.json" );

wfLoadExtension( 'DynamicPageList4', "$ysyExtensionsPath/DynamicPageList4/extension.json" );

// E
wfLoadExtension( 'Elastica', "$ysyExtensionsPath/Elastica/extension.json" );

wfLoadExtension( 'Echo', "$ysyExtensionsPath/Echo/extension.json" );
/// Echo增强设置
$wgEchoEmailFooterAddress = '有兽档案馆，开放的有兽焉wiki';

wfLoadExtension( 'EmailAuth', "$ysyExtensionsPath/EmailAuth/extension.json" );

wfLoadExtension( 'EventLogging', "$ysyExtensionsPath/EventLogging/extension.json" );
$wgEventLoggingBaseUri = '/beacon/event';
#$wgEventLoggingServiceUri = '/beacon/intake-analytics';
$wgEventLoggingStreamNames = true;

// F
wfLoadExtension( 'FeaturedFeeds', "$ysyExtensionsPath/FeaturedFeeds/extension.json" );
$wgFeaturedFeeds['ysarchives-biweekly'] = [
	'page' => 'Ffeed-ysarchives-biweekly-page',
	'title' => 'Ffeed-ysarchives-biweekly-title',
	'description' => 'Ffeed-ysarchives-biweekly-desc',
	'short-title' => 'Ffeed-ysarchives-biweekly-short-title',
	'entryName' => 'Ffeed-ysarchives-biweekly-entry',
];
$wgFeaturedFeedsDefaults = [
'limit' => 5,
'inUserLanguage' => false,
];
$wgDisplayFeedsInSidebar = false;

wfLoadExtension( 'FileImporter', "$ysyExtensionsPath/FileImporter/extension.json" );
/// FileImporter
$wgFileImporterShowInputScreen = true;
$wgFileImporterRequiredRight = 'import';

// G
wfLoadExtension( 'Gadgets', "$ysyExtensionsPath/Gadgets/extension.json" );

// H
wfLoadExtension( 'HeaderTabs', "$ysyExtensionsPath/HeaderTabs/extension.json" );

// I
wfLoadExtension( 'ImageMap', "$ysyExtensionsPath/ImageMap/extension.json" );

wfLoadExtension( 'InputBox', "$ysyExtensionsPath/InputBox/extension.json" );

wfLoadExtension( 'InterwikiExtracts', "$ysyExtensionsPath/InterwikiExtracts/extension.json" );

// J
wfLoadExtension( 'JsonConfig', "$ysyExtensionsPath/JsonConfig/extension.json" );
/// JsonConfig 模型和数据源注册（Chart 扩展依赖 .chart / .tab 页面）
$wgJsonConfigModels = $wgJsonConfigModels ?? [];
$wgJsonConfigs = $wgJsonConfigs ?? [];

$wgJsonConfigModels['Tabular.JsonConfig'] = 'JsonConfig\JCTabularContent';
$wgJsonConfigs['Tabular.JsonConfig'] = [
	'namespace' => 486,
	'nsName' => 'Data',
	'pattern' => '/.\.tab$/',
	'license' => 'CC0-1.0',
	'isLocal' => true,
];

$wgJsonConfigModels['Chart.JsonConfig'] = 'MediaWiki\Extension\Chart\JCChartContent';
$wgJsonConfigs['Chart.JsonConfig'] = [
	'namespace' => 486,
	'nsName' => 'Data',
	'pattern' => '/.\.chart$/',
	'license' => 'CC0-1.0',
	'isLocal' => true,
];

// K

// L
wfLoadExtension( 'LabeledSectionTransclusion', "$ysyExtensionsPath/LabeledSectionTransclusion/extension.json" );

wfLoadExtension( 'Linter', "$ysyExtensionsPath/Linter/extension.json" );
$wgParsoidSettings = [
    'linting' => false,
];

wfLoadExtension( 'Lockdown', "$ysyExtensionsPath/Lockdown/extension.json" );
require_once "$ysySettingsPath/Lockdowns.php";

wfLoadExtension( 'LoginNotify', "$ysyExtensionsPath/LoginNotify/extension.json" );
/// 登录告警
$wgLoginNotifyAttemptsKnownIP = 5;
$wgLoginNotifyAttemptsNewIP = 3;

// M
wfLoadExtension( 'MatomoAnalytics', "$ysyExtensionsPath/MatomoAnalytics/extension.json" );
/// Matomo访问信息收集（配置键迁移见 Ext#14：MatomoAnalytics* 与旧 Matomo 键不兼容）
require_once "$ysySettingsPath/MatomoSettings.php";

wfLoadExtension( 'MassEditRegex', "$ysyExtensionsPath/MassEditRegex/extension.json" );

wfLoadExtension( 'MassMessage', "$ysyExtensionsPath/MassMessage/extension.json" );

wfLoadExtension( 'Math', "$ysyExtensionsPath/Math/extension.json" );
// Math
$wgDefaultUserOptions['math'] = 'mathjax';
$wgMathValidModes = ['mathjax'];

wfLoadExtension( 'MediaSearch', "$ysyExtensionsPath/MediaSearch/extension.json" );

wfLoadExtension( 'MultiBoilerplate', "$ysyExtensionsPath/MultiBoilerplate/extension.json" );

wfLoadExtension( 'MultimediaViewer', "$ysyExtensionsPath/MultimediaViewer/extension.json" );

wfLoadExtension( 'MyVariables', "$ysyExtensionsPath/MyVariables/extension.json" );

// N
wfLoadExtension( 'NewSignupPage', "$ysyExtensionsPath/NewSignupPage/extension.json" );
$wgNewSignupPageToSURL = 'https://youshou.wiki/wiki/LIB:TOS';
$wgNewSignupPagePPURL = 'https://youshou.wiki/wiki/LIB:PIPP';

wfLoadExtension( 'NewUserMessage', "$ysyExtensionsPath/NewUserMessage/extension.json" );

wfLoadExtension( 'Nuke', "$ysyExtensionsPath/Nuke/extension.json" );

// O
wfLoadExtension( 'OATHAuth', "$ysyExtensionsPath/OATHAuth/extension.json" );
/// 自 1.46 起 WebAuthn（安全密钥/通行密钥）已并入 OATHAuth，独立的 WebAuthn 扩展已归档，不再加载。
/// 通行密钥无密码登录（实验性；要求 HTTPS，且密钥须通过生物识别/PIN 用户验证）。
$wgOATHPasswordlessLogin = true;
/// 跨站共享通行密钥时设为根域名；单站默认取 $wgServer，无需设置。
# $wgWebAuthnRelyingPartyID = 'youshou.wiki';
# $wgWebAuthnRelyingPartyName = '有兽档案馆';
/// 1.47 已移除 $wgOATHRequiredForGroups / $wgOATHExclusiveRights，
/// 强制特定用户组启用 2FA 请改用核心配置 $wgRestrictedGroups（1.46+）：

wfLoadExtension( 'OAuth', "$ysyExtensionsPath/OAuth/extension.json" );
/// Oauth 秘钥
$wgMWOAuthSecureTokenTransfer = true;
$wgOAuth2PrivateKey = "/www/wwwroot/mw-utils/YsArchives-OauthKeys/private.key";
$wgOAuth2PublicKey = "/www/wwwroot/mw-utils/YsArchives-OauthKeys/public.key";

wfLoadExtension( 'OrphanedTalkPages', "$ysyExtensionsPath/OrphanedTalkPages/extension.json" );

// P
wfLoadExtension( 'PageImages', "$ysyExtensionsPath/PageImages/extension.json" );
$wgPageImagesExpandOpenSearchXml = true;
$wgPageImagesAPIDefaultLicense = 'any';

wfLoadExtension( 'PageForms', "$ysyExtensionsPath/PageForms/extension.json" );
# PageForms 设置
$wgPageFormsMaxLocalAutocompleteValues = 500;

wfLoadExtension( 'ParserFunctions', "$ysyExtensionsPath/ParserFunctions/extension.json" );

wfLoadExtension( 'ParserMigration', "$ysyExtensionsPath/ParserMigration/extension.json" );
/// 站点阅读视图默认 Parsoid；用户可在参数设置中选择"从不使用 Parsoid"回退传统解析器。
$wgUseParsoidParser = true;
$wgUseParsoidLinksUpdate = true;
/// 界面消息解析暂不切换，避免启用仍属实验性的 Parsoid message parser。
$wgUseParsoidMessages = false;
$wgParsoidSettings['wt2htmlLimits']['wikitextSize'] = 4 * 1024 * 1024;
$wgParserMigrationEnableParsoidArticlePages = true;
$wgParserMigrationEnableParsoidTalkPages = true;
$wgParserMigrationEnableParsoidMobileArticlePages = true;
$wgParserMigrationEnableParsoidMobileTalkPages = true;
$wgParserMigrationEnableParsoidPercentage = 100;
$wgParserMigrationEnableQueryString = false; # 保持用户选择以参数设置为准，不开放 ?useparsoid= 覆盖
$wgDefaultUserOptions['parsermigration-parsoid-readviews'] = 0; # 0 = 跟随站点默认（Parsoid）
/// 迁移期隔离 legacy/Parsoid parsercache，回退不互相污染（联动 TopRealm/MediaWiki#109）
$wgSplitParsoidParserCache = true;
/// Parsoid 预处理时把扩展标签保留为不透明 ExtTagPFragment，而非内联还原成字面标签 wikitext；
/// 修复 {{#tag:tabber}} 多层嵌套在 Parsoid 下被平铺的问题（T391624，TabberNeue README "Parsoid" 节）。
/// 实验性开关（1.47+）；若未来核心移除该开关需跟进调整。
$wgReturnExperimentalPFragmentTypes = [ 'ExtTagPFragment' ];

wfLoadExtension( 'PdfHandler', "$ysyExtensionsPath/PdfHandler/extension.json" );

wfLoadExtension( 'Poem', "$ysyExtensionsPath/Poem/extension.json" );

wfLoadExtension( 'Popups', "$ysyExtensionsPath/Popups/extension.json" );
$wgPopupsHideOptInOnPreferencesPage = true;

// Q
wfLoadExtension( 'QQConnect', "$ysyExtensionsPath/QQConnect/extension.json" );
require_once "$ysySettingsPath/QQConnectSettings.php";

// R
wfLoadExtension( 'RegexFunctions', "$ysyExtensionsPath/RegexFunctions/extension.json" );

wfLoadExtension( 'RelatedArticles', "$ysyExtensionsPath/RelatedArticles/extension.json" );
/// RelatedArticles：页底“阅读更多”相关条目，新版已无 BetaFeatures 开关，默认对所有用户启用
$wgRelatedArticlesUseCirrusSearch = true;
$wgRelatedArticlesUseCirrusSearchApiUrl = '/api.php';

wfLoadExtension( 'ReplaceText', "$ysyExtensionsPath/ReplaceText/extension.json" );

wfLoadExtension( 'RevisionSlider', "$ysyExtensionsPath/RevisionSlider/extension.json" );

wfLoadExtension( 'RNRSHook', "$ysyExtensionsPath/RNRSHook/extension.json" );

// S
wfLoadExtension( 'SandboxLink', "$ysyExtensionsPath/SandboxLink/extension.json" );

wfLoadExtension( 'Scribunto', "$ysyExtensionsPath/Scribunto/extension.json" );
$wgScribuntoDefaultEngine = 'luasandbox';
$wgScribuntoUseCodeEditor = true;

wfLoadExtension( 'SearchVue', "$ysyExtensionsPath/SearchVue/extension.json" );

wfLoadExtension( 'SecureLinkFixer', "$ysyExtensionsPath/SecureLinkFixer/extension.json" );

wfLoadExtension( 'SemanticMediaWiki', "$ysyExtensionsPath/SemanticMediaWiki/extension.json" );
/// SMW语义维基配置及插件配置、调优
#$smwgEnabledFulltextSearch = true;
$smwgQMaxLimit = 5000;
$smwgQMaxInlineLimit = 5000;
$smwgQEqualitySupport = 'some';
$smwgQueryResultCacheType = 'redis-local';   # 查询结果缓存跨进程共享
$smwgMainCacheType = 'redis-local';          # EntityCache 等，CLI disposeOutdatedEntities 才能与 web 互通
$smwgQMaxSize = 16;
$wgDefaultUserOptions['smw-prefs-general-options-show-entity-issue-panel'] = false;

$wgExtensionFunctions[] = function() use ( &$wgGroupPermissions ) {
    unset( $wgGroupPermissions['smwadministrator'] );
    unset( $wgGroupPermissions['smwcurator'] );
};
wfLoadExtension( 'SemanticScribunto', "$ysyExtensionsPath/SemanticScribunto/extension.json" );

wfLoadExtension( 'SemanticDrilldown', "$ysyExtensionsPath/SemanticDrilldown/extension.json" );

wfLoadExtension( 'SemanticResultFormats', "$ysyExtensionsPath/SemanticResultFormats/extension.json" );

wfLoadExtension( 'SemanticMetaTags', "$ysyExtensionsPath/SemanticMetaTags/extension.json" );

wfLoadExtension( 'ShortDescription', "$ysyExtensionsPath/ShortDescription/extension.json" );

wfLoadExtension( 'SimpleTooltip', "$ysyExtensionsPath/SimpleTooltip/extension.json" );

wfLoadExtension( 'SpamBlacklist', "$ysyExtensionsPath/SpamBlacklist/extension.json" );

wfLoadExtension( 'SyntaxHighlight_GeSHi', "$ysyExtensionsPath/SyntaxHighlight_GeSHi/extension.json" );

// T
wfLoadExtension( 'TabberNeue', "$ysyExtensionsPath/TabberNeue/extension.json" );
$wgTabberNeueEnableAnimation = true;
$wgTabberNeueUpdateLocationOnTabChange = true;

wfLoadExtension( 'Thumbro' , "$ysyExtensionsPath/Thumbro/extension.json" );
$wgThumbroExposeTestPage = true;
## 修复 libvips 8.14 下视频 poster(JPEG) 复用 Thumbro webp 参数导致的报错
## 与默认配置一致，仅删除 image/jpeg 块的 smart_subsample、effort（webp 专属参数）
$wgThumbroOptions = [
	'image/gif' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'gif2webp',
				'when' => [ 'animated' => true, 'alpha' => true, 'underThreshold' => true ],
				'options' => [ 'mixed' => '', 'q' => '80', 'm' => '4' ],
			],
			[
				'encoder' => 'vips-webp',
				'when' => [ 'animated' => true, 'underThreshold' => true ],
				'options' => [ 'strip' => 'true', 'Q' => '90' ],
			],
			[
				'encoder' => 'vips-webp',
				'options' => [ 'strip' => 'true', 'Q' => '90' ],
			],
		],
	],
	'image/jpeg' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'vips-webp',
				'options' => [ 'strip' => 'true', 'Q' => '80' ],
			],
		],
	],
	'image/png' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'vips-webp',
				'options' => [ 'near_lossless' => 'true', 'Q' => '60', 'strip' => 'true' ],
			],
		],
	],
	'image/webp' => [
		'enabled' => true,
		'resize' => [ 'options' => [] ],
		'encode' => [
			[
				'encoder' => 'vips-webp',
				'when' => [ 'animated' => true ],
				'options' => [ 'strip' => 'true', 'Q' => '90' ],
			],
			[
				'encoder' => 'cwebp',
				'options' => [ 'q' => '80', 'm' => '6' ],
			],
			[
				'encoder' => 'vips-webp',
				'options' => [ 'strip' => 'true', 'Q' => '90' ],
			],
		],
	],
];

wfLoadExtension( 'TemplateData', "$ysyExtensionsPath/TemplateData/extension.json" );

wfLoadExtension( 'TemplateSandbox', "$ysyExtensionsPath/TemplateSandbox/extension.json" );

wfLoadExtension( 'TemplateStyles', "$ysyExtensionsPath/TemplateStyles/extension.json" );

wfLoadExtension( 'TemplateStylesExtender', "$ysyExtensionsPath/TemplateStylesExtender/extension.json" );

wfLoadExtension( 'TemplateWizard', "$ysyExtensionsPath/TemplateWizard/extension.json" );

wfLoadExtension( 'TextExtracts', "$ysyExtensionsPath/TextExtracts/extension.json" );
$wgExtractsRemoveClasses = [
    'table',
    'div',
    'figure',
    'script',
    'input',
    'style',
    'ul.gallery',
    '.mw-editsection',
    'sup.reference',
    'ol.references',
    '.error',
    '.nomobile',
    '.noprint',
    '.noexcerpt',
    '.sortkey',
    '.metadata',
    'span.coordinates',
    'span.geo-multi-punct',
    'span.geo-nondefault',
    '#coordinates',
];

wfLoadExtension( 'Thanks', "$ysyExtensionsPath/Thanks/extension.json" );

wfLoadExtension( 'TimedMediaHandler', "$ysyExtensionsPath/TimedMediaHandler/extension.json" );
$wgFFmpegLocation = '/usr/bin/ffmpeg';
$wgMinimumVideoPlayerSize = 200;
$wgEnableTranscode = true;
$wgJobTypesExcludedFromDefaultQueue[] = 'webVideoTranscode';
$wgJobTypesExcludedFromDefaultQueue[] = 'webVideoTranscodePrioritized';
$wgTranscodeBackgroundTimeLimit = 3600 * 8;
$wgTranscodeBackgroundMemoryLimit = 2 * 1024 * 1024 * 1024; // 2GB avconv, ffmpeg2theora mmap resources so virtual memory needs to be high enough
$wgTranscodeBackgroundSizeLimit = 4 * 1024 * 1024; // 4GB
$wgFFmpegThreads = 1;
$wgTimedTextNS = 710;
$wgTimedTextForeignNamespaces = [];
$wgEnabledTranscodeSet = [
    '160p.webm' => false,
    '240p.webm' => false,
    '360p.webm' => true,
    '480p.webm' => true,
    '720p.webm' => true,
    '1080p.webm' => true,
];
$wgEnabledAudioTranscodeSet = [
    'ogg' => true,    // ogg+vorbis
    'opus' => false,  // ogg+opus
    'mp3' => true,    // raw mp3
    'm4a' => true,    // mp4+aac (mp4a.40.5)
];
// If mp3 source assets can be ingested:
// If mp4 source assets can be ingested:
$wgTmhEnableMp4Uploads = true;
// If you use ffmpeg 2, it can be set to true

wfLoadExtension( 'TitleBlacklist', "$ysyExtensionsPath/TitleBlacklist/extension.json" );

wfLoadExtension( 'TwoColConflict', "$ysyExtensionsPath/TwoColConflict/extension.json" );

// U
wfLoadExtension( 'UploadsLink', "$ysyExtensionsPath/UploadsLink/extension.json" );

wfLoadExtension( 'UploadWizard', "$ysyExtensionsPath/UploadWizard/extension.json" );

wfLoadExtension( 'UserMerge', "$ysyExtensionsPath/UserMerge/extension.json" );
$wgUserMergeProtectedGroups = [ 'sysop', 'steward' ];

// V
//wfLoadExtension( 'VEForAll', "$ysyExtensionsPath/VEForAll/extension.json" );

wfLoadExtension( 'VisualEditor', "$ysyExtensionsPath/VisualEditor/extension.json" );
$wgVisualEditorEnableBetaFeature = true;
$wgVisualEditorTabPosition = 'after';
$wgVisualEditorAvailableNamespaces = [
    'File' => false,
    'Extra' => true,
    'Project' => true,
    'Help' => true,
    'Draft' => true,
    'Fanmade' => true,
    'Talk' => true,
    'Category' => false,
    'Template' => false,
    'Property' => false,
];
$wgVisualEditorDisableForAnons = true;

// W
wfLoadExtension( 'Widgets', "$ysyExtensionsPath/Widgets/extension.json" );
$wgExtensionFunctions[] = function() use ( &$wgGroupPermissions ) {
    // 移除 widgeteditor 权限，防止普通用户编辑 Widgets，提升安全性
        unset( $wgGroupPermissions['widgeteditor'] );
};

wfLoadExtension( 'WikiEditor', "$ysyExtensionsPath/WikiEditor/extension.json" );
// 启用WikiEditor扩展提供的Beta工具栏（新版编辑工具栏），提升编辑体验
$wgDefaultUserOptions['usebetatoolbar'] = 1; // user option provided by WikiEditor extension
$wgDefaultUserOptions['usebetatoolbar'] = 1; // user option provided by WikiEditor extension

wfLoadExtension( 'WikiLove', "$ysyExtensionsPath/WikiLove/extension.json" );
$wgWikiLoveGlobal = true;

#wfLoadExtension( 'WikiSEO', "$ysyExtensionsPath/WikiSEO/extension.json" );
# SEO配置
#$wgWikiSeoDefaultLanguage = 'zh';
#$wgWikiSeoEnableAutoDescription = false;

// Y
wfLoadExtension( 'YsArchivesFireExtinguisher', "$ysyExtensionsPath/YsArchives-FireExtinguisher/extension.json" );

wfLoadExtension( 'YsArchivesMessages', "$ysyExtensionsPath/YsArchivesMessages/extension.json" );