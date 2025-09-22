<?php
// source: phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.neon
// source: phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level6.neon
// source: /app/phpstan.neon.dist
// source: array

/** @noinspection PhpParamsInspection,PhpMethodMayBeStaticInspection */

declare(strict_types=1);

class Container_be215ac20a extends _PHPStan_8996d3948\Nette\DI\Container
{
	protected $tags = [
		'phpstan.broker.dynamicMethodReturnTypeExtension' => [
			'06' => true,
			'027' => true,
			'028' => true,
			'080' => true,
			'091' => true,
			'0100' => true,
			'0125' => true,
			'0132' => true,
			'0144' => true,
			'0149' => true,
			'0185' => true,
			'0689' => true,
			'0690' => true,
			'0691' => true,
			'0692' => true,
			'0693' => true,
			'0694' => true,
			'0695' => true,
			'0696' => true,
			'0697' => true,
			'0698' => true,
			'0699' => true,
			'0719' => true,
			'0720' => true,
			'0721' => true,
			'0722' => true,
			'0727' => true,
			'0729' => true,
			'0730' => true,
			'0731' => true,
			'0732' => true,
			'0733' => true,
			'0735' => true,
			'0737' => true,
			'0739' => true,
			'0740' => true,
			'0742' => true,
			'0743' => true,
			'0744' => true,
			'0745' => true,
			'0746' => true,
			'0747' => true,
			'0748' => true,
			'0750' => true,
			'0751' => true,
			'0752' => true,
			'0753' => true,
			'0754' => true,
			'0755' => true,
			'0758' => true,
			'0759' => true,
			'0760' => true,
			'0763' => true,
			'0764' => true,
		],
		'phpstan.broker.dynamicFunctionReturnTypeExtension' => [
			'010' => true,
			'012' => true,
			'013' => true,
			'017' => true,
			'018' => true,
			'020' => true,
			'021' => true,
			'022' => true,
			'023' => true,
			'029' => true,
			'030' => true,
			'031' => true,
			'034' => true,
			'036' => true,
			'037' => true,
			'038' => true,
			'040' => true,
			'042' => true,
			'043' => true,
			'044' => true,
			'045' => true,
			'046' => true,
			'047' => true,
			'049' => true,
			'050' => true,
			'053' => true,
			'054' => true,
			'055' => true,
			'057' => true,
			'058' => true,
			'059' => true,
			'060' => true,
			'062' => true,
			'063' => true,
			'066' => true,
			'068' => true,
			'069' => true,
			'070' => true,
			'071' => true,
			'073' => true,
			'074' => true,
			'075' => true,
			'076' => true,
			'078' => true,
			'079' => true,
			'081' => true,
			'082' => true,
			'083' => true,
			'084' => true,
			'086' => true,
			'089' => true,
			'093' => true,
			'094' => true,
			'097' => true,
			'0101' => true,
			'0103' => true,
			'0104' => true,
			'0105' => true,
			'0108' => true,
			'0109' => true,
			'0111' => true,
			'0112' => true,
			'0114' => true,
			'0115' => true,
			'0116' => true,
			'0117' => true,
			'0118' => true,
			'0119' => true,
			'0123' => true,
			'0125' => true,
			'0126' => true,
			'0127' => true,
			'0128' => true,
			'0131' => true,
			'0133' => true,
			'0134' => true,
			'0135' => true,
			'0139' => true,
			'0141' => true,
			'0142' => true,
			'0143' => true,
			'0145' => true,
			'0146' => true,
			'0147' => true,
			'0148' => true,
			'0150' => true,
			'0152' => true,
			'0154' => true,
			'0155' => true,
			'0157' => true,
			'0159' => true,
			'0160' => true,
			'0161' => true,
			'0163' => true,
			'0164' => true,
			'0165' => true,
			'0166' => true,
			'0167' => true,
			'0168' => true,
			'0169' => true,
			'0170' => true,
			'0172' => true,
			'0174' => true,
			'0176' => true,
		],
		'phpstan.typeSpecifier.functionTypeSpecifyingExtension' => [
			'011' => true,
			'015' => true,
			'019' => true,
			'026' => true,
			'033' => true,
			'048' => true,
			'052' => true,
			'056' => true,
			'065' => true,
			'085' => true,
			'088' => true,
			'0102' => true,
			'0110' => true,
			'0129' => true,
			'0130' => true,
			'0137' => true,
			'0151' => true,
			'0158' => true,
			'0171' => true,
			'0173' => true,
		],
		'phpstan.dynamicMethodThrowTypeExtension' => ['024' => true, '072' => true, '0136' => true],
		'phpstan.broker.dynamicStaticMethodReturnTypeExtension' => [
			'025' => true,
			'039' => true,
			'051' => true,
			'091' => true,
			'0107' => true,
			'0156' => true,
			'0162' => true,
			'0749' => true,
		],
		'phpstan.functionParameterOutTypeExtension' => ['035' => true, '090' => true, '098' => true],
		'phpstan.dynamicStaticMethodThrowTypeExtension' => [
			'041' => true,
			'067' => true,
			'077' => true,
			'095' => true,
			'096' => true,
			'0121' => true,
			'0122' => true,
			'0124' => true,
		],
		'phpstan.broker.operatorTypeSpecifyingExtension' => ['061' => true],
		'phpstan.broker.propertiesClassReflectionExtension' => ['064' => true],
		'phpstan.dynamicFunctionThrowTypeExtension' => ['099' => true, '0120' => true, '0138' => true],
		'phpstan.typeSpecifier.methodTypeSpecifyingExtension' => [
			'0106' => true,
			'0723' => true,
			'0724' => true,
			'0725' => true,
			'0726' => true,
			'0728' => true,
			'0736' => true,
			'0741' => true,
			'0761' => true,
		],
		'phpstan.functionParameterClosureTypeExtension' => ['0175' => true],
		'phpstan.broker.allowedSubTypesClassReflectionExtension' => ['0201' => true, '0202' => true],
		'phpstan.diagnoseExtension' => ['0205' => true, '0757' => true],
		'phpstan.stubFilesExtension' => ['0244' => true, '0246' => true, '0247' => true, '0250' => true, '0756' => true],
		'phpstan.parser.richParserNodeVisitor' => [
			'0256' => true,
			'0257' => true,
			'0258' => true,
			'0259' => true,
			'0260' => true,
			'0261' => true,
			'0262' => true,
			'0263' => true,
			'0264' => true,
			'0265' => true,
			'0266' => true,
			'0267' => true,
			'0268' => true,
			'0269' => true,
			'0270' => true,
			'0271' => true,
			'0272' => true,
			'0273' => true,
			'0274' => true,
			'0275' => true,
			'0277' => true,
			'0278' => true,
		],
		'phpstan.rules.rule' => [
			'0289' => true,
			'0290' => true,
			'0291' => true,
			'0292' => true,
			'0293' => true,
			'0329' => true,
			'0330' => true,
			'0331' => true,
			'0332' => true,
			'0333' => true,
			'0334' => true,
			'0335' => true,
			'0336' => true,
			'0337' => true,
			'0338' => true,
			'0362' => true,
			'0363' => true,
			'0364' => true,
			'0365' => true,
			'0366' => true,
			'0367' => true,
			'0368' => true,
			'0369' => true,
			'0370' => true,
			'0371' => true,
			'0372' => true,
			'0373' => true,
			'0374' => true,
			'0375' => true,
			'0376' => true,
			'0377' => true,
			'0378' => true,
			'0379' => true,
			'0380' => true,
			'0381' => true,
			'0382' => true,
			'0383' => true,
			'0384' => true,
			'0385' => true,
			'0386' => true,
			'0387' => true,
			'0388' => true,
			'0389' => true,
			'0390' => true,
			'0391' => true,
			'0392' => true,
			'0393' => true,
			'0394' => true,
			'0395' => true,
			'0396' => true,
			'0397' => true,
			'0398' => true,
			'0399' => true,
			'0400' => true,
			'0401' => true,
			'0402' => true,
			'0403' => true,
			'0404' => true,
			'0405' => true,
			'0406' => true,
			'0407' => true,
			'0408' => true,
			'0409' => true,
			'0410' => true,
			'0411' => true,
			'0412' => true,
			'0413' => true,
			'0414' => true,
			'0415' => true,
			'0416' => true,
			'0417' => true,
			'0418' => true,
			'0419' => true,
			'0420' => true,
			'0421' => true,
			'0422' => true,
			'0423' => true,
			'0424' => true,
			'0425' => true,
			'0426' => true,
			'0427' => true,
			'0428' => true,
			'0429' => true,
			'0430' => true,
			'0431' => true,
			'0432' => true,
			'0433' => true,
			'0434' => true,
			'0435' => true,
			'0436' => true,
			'0437' => true,
			'0438' => true,
			'0439' => true,
			'0440' => true,
			'0441' => true,
			'0442' => true,
			'0443' => true,
			'0444' => true,
			'0445' => true,
			'0446' => true,
			'0447' => true,
			'0448' => true,
			'0449' => true,
			'0450' => true,
			'0451' => true,
			'0452' => true,
			'0453' => true,
			'0454' => true,
			'0455' => true,
			'0456' => true,
			'0457' => true,
			'0458' => true,
			'0459' => true,
			'0460' => true,
			'0461' => true,
			'0462' => true,
			'0463' => true,
			'0464' => true,
			'0465' => true,
			'0466' => true,
			'0467' => true,
			'0468' => true,
			'0469' => true,
			'0470' => true,
			'0471' => true,
			'0472' => true,
			'0473' => true,
			'0474' => true,
			'0475' => true,
			'0476' => true,
			'0477' => true,
			'0478' => true,
			'0479' => true,
			'0480' => true,
			'0481' => true,
			'0482' => true,
			'0483' => true,
			'0484' => true,
			'0485' => true,
			'0486' => true,
			'0487' => true,
			'0488' => true,
			'0489' => true,
			'0490' => true,
			'0491' => true,
			'0492' => true,
			'0493' => true,
			'0494' => true,
			'0495' => true,
			'0496' => true,
			'0497' => true,
			'0498' => true,
			'0499' => true,
			'0500' => true,
			'0501' => true,
			'0502' => true,
			'0503' => true,
			'0504' => true,
			'0505' => true,
			'0506' => true,
			'0507' => true,
			'0508' => true,
			'0509' => true,
			'0510' => true,
			'0511' => true,
			'0512' => true,
			'0513' => true,
			'0514' => true,
			'0515' => true,
			'0516' => true,
			'0517' => true,
			'0518' => true,
			'0519' => true,
			'0520' => true,
			'0521' => true,
			'0522' => true,
			'0523' => true,
			'0524' => true,
			'0525' => true,
			'0526' => true,
			'0527' => true,
			'0528' => true,
			'0529' => true,
			'0530' => true,
			'0531' => true,
			'0532' => true,
			'0533' => true,
			'0534' => true,
			'0535' => true,
			'0536' => true,
			'0537' => true,
			'0538' => true,
			'0539' => true,
			'0540' => true,
			'0541' => true,
			'0542' => true,
			'0543' => true,
			'0544' => true,
			'0545' => true,
			'0546' => true,
			'0547' => true,
			'0548' => true,
			'0549' => true,
			'0550' => true,
			'0551' => true,
			'0552' => true,
			'0553' => true,
			'0554' => true,
			'0555' => true,
			'0556' => true,
			'0557' => true,
			'0558' => true,
			'0559' => true,
			'0560' => true,
			'0561' => true,
			'0562' => true,
			'0563' => true,
			'0564' => true,
			'0565' => true,
			'0566' => true,
			'0567' => true,
			'0568' => true,
			'0569' => true,
			'0570' => true,
			'0571' => true,
			'0572' => true,
			'0573' => true,
			'0574' => true,
			'0575' => true,
			'0576' => true,
			'0577' => true,
			'0578' => true,
			'0579' => true,
			'0580' => true,
			'0581' => true,
			'0582' => true,
			'0583' => true,
			'0584' => true,
			'0585' => true,
			'0586' => true,
			'0587' => true,
			'0588' => true,
			'0589' => true,
			'0590' => true,
			'0591' => true,
			'0592' => true,
			'0593' => true,
			'0594' => true,
			'0595' => true,
			'0596' => true,
			'0597' => true,
			'0598' => true,
			'0599' => true,
			'0600' => true,
			'0601' => true,
			'0602' => true,
			'0603' => true,
			'0604' => true,
			'0605' => true,
			'0606' => true,
			'0607' => true,
			'0608' => true,
			'0609' => true,
			'0610' => true,
			'0611' => true,
			'0612' => true,
			'0613' => true,
			'0614' => true,
			'0615' => true,
			'0616' => true,
			'0617' => true,
			'0618' => true,
			'0619' => true,
			'0620' => true,
			'0621' => true,
			'0622' => true,
			'0623' => true,
			'0624' => true,
			'0625' => true,
			'0626' => true,
			'0627' => true,
			'0628' => true,
			'0629' => true,
			'0630' => true,
			'0631' => true,
			'0632' => true,
			'0633' => true,
			'0634' => true,
			'0635' => true,
			'0636' => true,
			'0637' => true,
			'0638' => true,
			'0639' => true,
			'0640' => true,
			'0641' => true,
			'0642' => true,
			'0643' => true,
			'0644' => true,
			'0645' => true,
			'0646' => true,
			'0647' => true,
			'0648' => true,
			'0649' => true,
			'0650' => true,
			'0651' => true,
			'0652' => true,
			'0653' => true,
			'0654' => true,
			'0655' => true,
			'0656' => true,
			'0657' => true,
			'0710' => true,
			'0711' => true,
			'0712' => true,
			'rules.0' => true,
			'rules.1' => true,
			'rules.2' => true,
			'rules.3' => true,
			'rules.4' => true,
			'rules.5' => true,
		],
		'phpstan.collector' => [
			'0658' => true,
			'0659' => true,
			'0660' => true,
			'0661' => true,
			'0662' => true,
			'0663' => true,
			'0664' => true,
			'0665' => true,
			'0666' => true,
		],
		'phpstan.broker.expressionTypeResolverExtension' => ['0734' => true],
		'phpstan.properties.readWriteExtension' => ['0762' => true],
		'phpstan.additionalConstructorsExtension' => ['0762' => true],
		'phpstan.resultCacheMetaExtension' => ['0765' => true],
	];

	protected $types = ['container' => '_PHPStan_8996d3948\Nette\DI\Container'];
	protected $aliases = [];

	protected $wiring = [
		'_PHPStan_8996d3948\Nette\DI\Container' => [['container']],
		'PHPStan\Rules\Rule' => [
			[
				'0289',
				'0290',
				'0291',
				'0292',
				'0293',
				'0329',
				'0330',
				'0331',
				'0332',
				'0333',
				'0334',
				'0335',
				'0336',
				'0337',
				'0338',
				'0688',
				'0700',
				'0701',
				'0702',
				'0703',
				'0704',
				'0710',
				'0711',
				'0712',
				'0713',
				'0714',
			],
			[
				'rules.0',
				'rules.1',
				'rules.2',
				'rules.3',
				'rules.4',
				'rules.5',
				'0362',
				'0363',
				'0364',
				'0365',
				'0366',
				'0367',
				'0368',
				'0369',
				'0370',
				'0371',
				'0372',
				'0373',
				'0374',
				'0375',
				'0376',
				'0377',
				'0378',
				'0379',
				'0380',
				'0381',
				'0382',
				'0383',
				'0384',
				'0385',
				'0386',
				'0387',
				'0388',
				'0389',
				'0390',
				'0391',
				'0392',
				'0393',
				'0394',
				'0395',
				'0396',
				'0397',
				'0398',
				'0399',
				'0400',
				'0401',
				'0402',
				'0403',
				'0404',
				'0405',
				'0406',
				'0407',
				'0408',
				'0409',
				'0410',
				'0411',
				'0412',
				'0413',
				'0414',
				'0415',
				'0416',
				'0417',
				'0418',
				'0419',
				'0420',
				'0421',
				'0422',
				'0423',
				'0424',
				'0425',
				'0426',
				'0427',
				'0428',
				'0429',
				'0430',
				'0431',
				'0432',
				'0433',
				'0434',
				'0435',
				'0436',
				'0437',
				'0438',
				'0439',
				'0440',
				'0441',
				'0442',
				'0443',
				'0444',
				'0445',
				'0446',
				'0447',
				'0448',
				'0449',
				'0450',
				'0451',
				'0452',
				'0453',
				'0454',
				'0455',
				'0456',
				'0457',
				'0458',
				'0459',
				'0460',
				'0461',
				'0462',
				'0463',
				'0464',
				'0465',
				'0466',
				'0467',
				'0468',
				'0469',
				'0470',
				'0471',
				'0472',
				'0473',
				'0474',
				'0475',
				'0476',
				'0477',
				'0478',
				'0479',
				'0480',
				'0481',
				'0482',
				'0483',
				'0484',
				'0485',
				'0486',
				'0487',
				'0488',
				'0489',
				'0490',
				'0491',
				'0492',
				'0493',
				'0494',
				'0495',
				'0496',
				'0497',
				'0498',
				'0499',
				'0500',
				'0501',
				'0502',
				'0503',
				'0504',
				'0505',
				'0506',
				'0507',
				'0508',
				'0509',
				'0510',
				'0511',
				'0512',
				'0513',
				'0514',
				'0515',
				'0516',
				'0517',
				'0518',
				'0519',
				'0520',
				'0521',
				'0522',
				'0523',
				'0524',
				'0525',
				'0526',
				'0527',
				'0528',
				'0529',
				'0530',
				'0531',
				'0532',
				'0533',
				'0534',
				'0535',
				'0536',
				'0537',
				'0538',
				'0539',
				'0540',
				'0541',
				'0542',
				'0543',
				'0544',
				'0545',
				'0546',
				'0547',
				'0548',
				'0549',
				'0550',
				'0551',
				'0552',
				'0553',
				'0554',
				'0555',
				'0556',
				'0557',
				'0558',
				'0559',
				'0560',
				'0561',
				'0562',
				'0563',
				'0564',
				'0565',
				'0566',
				'0567',
				'0568',
				'0569',
				'0570',
				'0571',
				'0572',
				'0573',
				'0574',
				'0575',
				'0576',
				'0577',
				'0578',
				'0579',
				'0580',
				'0581',
				'0582',
				'0583',
				'0584',
				'0585',
				'0586',
				'0587',
				'0588',
				'0589',
				'0590',
				'0591',
				'0592',
				'0593',
				'0594',
				'0595',
				'0596',
				'0597',
				'0598',
				'0599',
				'0600',
				'0601',
				'0602',
				'0603',
				'0604',
				'0605',
				'0606',
				'0607',
				'0608',
				'0609',
				'0610',
				'0611',
				'0612',
				'0613',
				'0614',
				'0615',
				'0616',
				'0617',
				'0618',
				'0619',
				'0620',
				'0621',
				'0622',
				'0623',
				'0624',
				'0625',
				'0626',
				'0627',
				'0628',
				'0629',
				'0630',
				'0631',
				'0632',
				'0633',
				'0634',
				'0635',
				'0636',
				'0637',
				'0638',
				'0639',
				'0640',
				'0641',
				'0642',
				'0643',
				'0644',
				'0645',
				'0646',
				'0647',
				'0648',
				'0649',
				'0650',
				'0651',
				'0652',
				'0653',
				'0654',
				'0655',
				'0656',
				'0657',
			],
		],
		'PHPStan\Rules\Symfony\ContainerInterfacePrivateServiceRule' => [['rules.0']],
		'PHPStan\Rules\Symfony\ContainerInterfaceUnknownServiceRule' => [['rules.1']],
		'PHPStan\Rules\Symfony\UndefinedArgumentRule' => [['rules.2']],
		'PHPStan\Rules\Symfony\InvalidArgumentDefaultValueRule' => [['rules.3']],
		'PHPStan\Rules\Symfony\UndefinedOptionRule' => [['rules.4']],
		'PHPStan\Rules\Symfony\InvalidOptionDefaultValueRule' => [['rules.5']],
		'PHPStan\Command\ErrorFormatter\ErrorFormatter' => [
			[
				'errorFormatter.github',
				'errorFormatter.checkstyle',
				'errorFormatter.teamcity',
				'errorFormatter.table',
				'errorFormatter.junit',
				'errorFormatter.raw',
				'errorFormatter.gitlab',
				'errorFormatter.json',
				'errorFormatter.prettyJson',
			],
			['01'],
		],
		'PHPStan\Command\ErrorFormatter\GithubErrorFormatter' => [['errorFormatter.github']],
		'PHPStan\Command\ErrorFormatter\CheckstyleErrorFormatter' => [['errorFormatter.checkstyle']],
		'PHPStan\Command\ErrorFormatter\TeamcityErrorFormatter' => [['errorFormatter.teamcity']],
		'PHPStan\Command\ErrorFormatter\TableErrorFormatter' => [['errorFormatter.table']],
		'PHPStan\Command\ErrorFormatter\JunitErrorFormatter' => [['errorFormatter.junit']],
		'PHPStan\Command\ErrorFormatter\RawErrorFormatter' => [['errorFormatter.raw']],
		'PHPStan\Command\ErrorFormatter\GitlabErrorFormatter' => [['errorFormatter.gitlab']],
		'PHPStan\Command\ErrorFormatter\CiDetectedErrorFormatter' => [['01']],
		'PHPStan\Command\AnalyseApplication' => [['02']],
		'PHPStan\Command\FixerApplication' => [['03']],
		'PHPStan\Command\AnalyserRunner' => [['04']],
		'PHPStan\Type\TypeAliasResolverProvider' => [['05']],
		'PHPStan\Type\LazyTypeAliasResolverProvider' => [['05']],
		'PHPStan\Type\DynamicMethodReturnTypeExtension' => [
			[
				'06',
				'027',
				'028',
				'080',
				'091',
				'0100',
				'0125',
				'0132',
				'0144',
				'0149',
				'0185',
				'0689',
				'0690',
				'0691',
				'0692',
				'0693',
				'0694',
				'0695',
				'0696',
				'0697',
				'0698',
				'0699',
				'0719',
				'0720',
				'0721',
				'0722',
				'0727',
				'0729',
				'0730',
				'0731',
				'0732',
				'0733',
				'0735',
				'0737',
				'0739',
				'0740',
				'0742',
				'0743',
				'0744',
				'0745',
				'0746',
				'0747',
				'0748',
				'0750',
				'0751',
				'0752',
				'0753',
				'0754',
				'0755',
				'0758',
				'0759',
				'0760',
				'0763',
				'0764',
			],
		],
		'PHPStan\Type\PHPStan\ClassNameUsageLocationCreateIdentifierDynamicReturnTypeExtension' => [['06']],
		'PHPStan\Type\TypeAliasResolver' => [['07']],
		'PHPStan\Type\UsefulTypeAliasResolver' => [['07']],
		'PHPStan\Type\ClosureTypeFactory' => [['08']],
		'PHPStan\Type\FileTypeMapper' => [0 => ['09'], 2 => [1 => 'stubFileTypeMapper']],
		'PHPStan\Type\DynamicFunctionReturnTypeExtension' => [
			[
				'010',
				'012',
				'013',
				'017',
				'018',
				'020',
				'021',
				'022',
				'023',
				'029',
				'030',
				'031',
				'034',
				'036',
				'037',
				'038',
				'040',
				'042',
				'043',
				'044',
				'045',
				'046',
				'047',
				'049',
				'050',
				'053',
				'054',
				'055',
				'057',
				'058',
				'059',
				'060',
				'062',
				'063',
				'066',
				'068',
				'069',
				'070',
				'071',
				'073',
				'074',
				'075',
				'076',
				'078',
				'079',
				'081',
				'082',
				'083',
				'084',
				'086',
				'089',
				'093',
				'094',
				'097',
				'0101',
				'0103',
				'0104',
				'0105',
				'0108',
				'0109',
				'0111',
				'0112',
				'0114',
				'0115',
				'0116',
				'0117',
				'0118',
				'0119',
				'0123',
				'0125',
				'0126',
				'0127',
				'0128',
				'0131',
				'0133',
				'0134',
				'0135',
				'0139',
				'0141',
				'0142',
				'0143',
				'0145',
				'0146',
				'0147',
				'0148',
				'0150',
				'0152',
				'0154',
				'0155',
				'0157',
				'0159',
				'0160',
				'0161',
				'0163',
				'0164',
				'0165',
				'0166',
				'0167',
				'0168',
				'0169',
				'0170',
				'0172',
				'0174',
				'0176',
			],
		],
		'PHPStan\Type\Php\PregFilterFunctionReturnTypeExtension' => [['010']],
		'PHPStan\Type\FunctionTypeSpecifyingExtension' => [
			[
				'011',
				'015',
				'019',
				'026',
				'033',
				'048',
				'052',
				'056',
				'065',
				'085',
				'088',
				'0102',
				'0110',
				'0129',
				'0130',
				'0137',
				'0151',
				'0158',
				'0171',
				'0173',
			],
		],
		'PHPStan\Analyser\TypeSpecifierAwareExtension' => [
			[
				'011',
				'015',
				'019',
				'026',
				'033',
				'048',
				'052',
				'056',
				'065',
				'076',
				'085',
				'088',
				'0102',
				'0106',
				'0110',
				'0129',
				'0130',
				'0137',
				'0151',
				'0158',
				'0171',
				'0173',
				'0723',
				'0724',
				'0725',
				'0726',
				'0728',
				'0736',
				'0741',
				'0761',
			],
		],
		'PHPStan\Type\Php\ArrayKeyExistsFunctionTypeSpecifyingExtension' => [['011']],
		'PHPStan\Type\Php\GetDebugTypeFunctionReturnTypeExtension' => [['012']],
		'PHPStan\Type\Php\MbConvertEncodingFunctionReturnTypeExtension' => [['013']],
		'PHPStan\Type\Php\IdateFunctionReturnTypeHelper' => [['014']],
		'PHPStan\Type\Php\StrContainingTypeSpecifyingExtension' => [['015']],
		'PHPStan\Type\Php\IsAFunctionTypeSpecifyingHelper' => [['016']],
		'PHPStan\Type\Php\ArrayFindFunctionReturnTypeExtension' => [['017']],
		'PHPStan\Type\Php\BcMathStringOrNullReturnTypeExtension' => [['018']],
		'PHPStan\Type\Php\DefineConstantTypeSpecifyingExtension' => [['019']],
		'PHPStan\Type\Php\GettimeofdayDynamicFunctionReturnTypeExtension' => [['020']],
		'PHPStan\Type\Php\ArrayMergeFunctionDynamicReturnTypeExtension' => [['021']],
		'PHPStan\Type\Php\ArrayColumnFunctionReturnTypeExtension' => [['022']],
		'PHPStan\Type\Php\GetCalledClassDynamicReturnTypeExtension' => [['023']],
		'PHPStan\Type\DynamicMethodThrowTypeExtension' => [['024', '072', '0136']],
		'PHPStan\Type\Php\DateTimeSubMethodThrowTypeExtension' => [['024']],
		'PHPStan\Type\DynamicStaticMethodReturnTypeExtension' => [
			['025', '039', '051', '091', '0107', '0156', '0162', '0749'],
		],
		'PHPStan\Type\Php\DateIntervalDynamicReturnTypeExtension' => [['025']],
		'PHPStan\Type\Php\AssertFunctionTypeSpecifyingExtension' => [['026']],
		'PHPStan\Type\Php\DsMapDynamicReturnTypeExtension' => [['027']],
		'PHPStan\Type\Php\ClosureBindToDynamicReturnTypeExtension' => [['028']],
		'PHPStan\Type\Php\GetClassDynamicReturnTypeExtension' => [['029']],
		'PHPStan\Type\Php\ArrayFillFunctionReturnTypeExtension' => [['030']],
		'PHPStan\Type\Php\MbStrlenFunctionReturnTypeExtension' => [['031']],
		'PHPStan\Type\Php\RegexArrayShapeMatcher' => [['032']],
		'PHPStan\Type\Php\DefinedConstantTypeSpecifyingExtension' => [['033']],
		'PHPStan\Type\Php\Base64DecodeDynamicFunctionReturnTypeExtension' => [['034']],
		'PHPStan\Type\FunctionParameterOutTypeExtension' => [['035', '090', '098']],
		'PHPStan\Type\Php\OpenSslEncryptParameterOutTypeExtension' => [['035']],
		'PHPStan\Type\Php\HashFunctionsReturnTypeExtension' => [['036']],
		'PHPStan\Type\Php\ArrayNextDynamicReturnTypeExtension' => [['037']],
		'PHPStan\Type\Php\MbFunctionsReturnTypeExtension' => [['038']],
		'PHPStan\Type\Php\PDOConnectReturnTypeExtension' => [['039']],
		'PHPStan\Type\Php\ArraySliceFunctionReturnTypeExtension' => [['040']],
		'PHPStan\Type\DynamicStaticMethodThrowTypeExtension' => [
			['041', '067', '077', '095', '096', '0121', '0122', '0124'],
		],
		'PHPStan\Type\Php\ReflectionFunctionConstructorThrowTypeExtension' => [['041']],
		'PHPStan\Type\Php\SscanfFunctionDynamicReturnTypeExtension' => [['042']],
		'PHPStan\Type\Php\ArrayValuesFunctionDynamicReturnTypeExtension' => [['043']],
		'PHPStan\Type\Php\DateTimeDynamicReturnTypeExtension' => [['044']],
		'PHPStan\Type\Php\ArrayKeyLastDynamicReturnTypeExtension' => [['045']],
		'PHPStan\Type\Php\IteratorToArrayFunctionReturnTypeExtension' => [['046']],
		'PHPStan\Type\Php\GettypeFunctionReturnTypeExtension' => [['047']],
		'PHPStan\Type\Php\SetTypeFunctionTypeSpecifyingExtension' => [['048']],
		'PHPStan\Type\Php\NumberFormatFunctionDynamicReturnTypeExtension' => [['049']],
		'PHPStan\Type\Php\ArrayShiftFunctionReturnTypeExtension' => [['050']],
		'PHPStan\Type\Php\ClosureFromCallableDynamicReturnTypeExtension' => [['051']],
		'PHPStan\Type\Php\IsAFunctionTypeSpecifyingExtension' => [['052']],
		'PHPStan\Type\Php\RandomIntFunctionReturnTypeExtension' => [['053']],
		'PHPStan\Type\Php\VersionCompareFunctionDynamicReturnTypeExtension' => [['054']],
		'PHPStan\Type\Php\StrtotimeFunctionReturnTypeExtension' => [['055']],
		'PHPStan\Type\Php\CtypeDigitFunctionTypeSpecifyingExtension' => [['056']],
		'PHPStan\Type\Php\MinMaxFunctionReturnTypeExtension' => [['057']],
		'PHPStan\Type\Php\ArrayChunkFunctionReturnTypeExtension' => [['058']],
		'PHPStan\Type\Php\LtrimFunctionReturnTypeExtension' => [['059']],
		'PHPStan\Type\Php\SubstrDynamicReturnTypeExtension' => [['060']],
		'PHPStan\Type\OperatorTypeSpecifyingExtension' => [['061']],
		'PHPStan\Type\Php\BcMathNumberOperatorTypeSpecifyingExtension' => [['061']],
		'PHPStan\Type\Php\ReplaceFunctionsDynamicReturnTypeExtension' => [['062']],
		'PHPStan\Type\Php\ArrayKeyDynamicReturnTypeExtension' => [['063']],
		'PHPStan\Reflection\PropertiesClassReflectionExtension' => [['064', '0681', '0682', '0684']],
		'PHPStan\Type\Php\SimpleXMLElementClassPropertyReflectionExtension' => [['064']],
		'PHPStan\Type\Php\MethodExistsTypeSpecifyingExtension' => [['065']],
		'PHPStan\Type\Php\IniGetReturnTypeExtension' => [['066']],
		'PHPStan\Type\Php\DateIntervalConstructorThrowTypeExtension' => [['067']],
		'PHPStan\Type\Php\StrRepeatFunctionReturnTypeExtension' => [['068']],
		'PHPStan\Type\Php\NonEmptyStringFunctionsReturnTypeExtension' => [['069']],
		'PHPStan\Type\Php\ArrayFindKeyFunctionReturnTypeExtension' => [['070']],
		'PHPStan\Type\Php\ArrayReduceFunctionReturnTypeExtension' => [['071']],
		'PHPStan\Type\Php\DateTimeModifyMethodThrowTypeExtension' => [['072']],
		'PHPStan\Type\Php\StrCaseFunctionsReturnTypeExtension' => [['073']],
		'PHPStan\Type\Php\FilterInputDynamicReturnTypeExtension' => [['074']],
		'PHPStan\Type\Php\ArrayFilterFunctionReturnTypeExtension' => [['075']],
		'PHPStan\Type\Php\TypeSpecifyingFunctionsDynamicReturnTypeExtension' => [['076']],
		'PHPStan\Type\Php\SimpleXMLElementConstructorThrowTypeExtension' => [['077']],
		'PHPStan\Type\Php\DateTimeCreateDynamicReturnTypeExtension' => [['078']],
		'PHPStan\Type\Php\PowFunctionReturnTypeExtension' => [['079']],
		'PHPStan\Type\Php\SimpleXMLElementXpathMethodReturnTypeExtension' => [['080']],
		'PHPStan\Type\Php\ArraySpliceFunctionReturnTypeExtension' => [['081']],
		'PHPStan\Type\Php\StrrevFunctionReturnTypeExtension' => [['082']],
		'PHPStan\Type\Php\OpensslCipherFunctionsReturnTypeExtension' => [['083']],
		'PHPStan\Type\Php\DateFormatFunctionReturnTypeExtension' => [['084']],
		'PHPStan\Type\Php\ClassExistsFunctionTypeSpecifyingExtension' => [['085']],
		'PHPStan\Type\Php\ArrayCombineFunctionReturnTypeExtension' => [['086']],
		'PHPStan\Type\Php\DateFunctionReturnTypeHelper' => [['087']],
		'PHPStan\Type\Php\IsCallableFunctionTypeSpecifyingExtension' => [['088']],
		'PHPStan\Type\Php\CountCharsFunctionDynamicReturnTypeExtension' => [['089']],
		'PHPStan\Type\Php\ParseStrParameterOutTypeExtension' => [['090']],
		'PHPStan\Type\Php\XMLReaderOpenReturnTypeExtension' => [['091']],
		'PHPStan\Type\Php\ConstantHelper' => [['092']],
		'PHPStan\Type\Php\RoundFunctionReturnTypeExtension' => [['093']],
		'PHPStan\Type\Php\ArrayRandFunctionReturnTypeExtension' => [['094']],
		'PHPStan\Type\Php\DateTimeZoneConstructorThrowTypeExtension' => [['095']],
		'PHPStan\Type\Php\ReflectionClassConstructorThrowTypeExtension' => [['096']],
		'PHPStan\Type\Php\TrimFunctionDynamicReturnTypeExtension' => [['097']],
		'PHPStan\Type\Php\PregMatchParameterOutTypeExtension' => [['098']],
		'PHPStan\Type\DynamicFunctionThrowTypeExtension' => [['099', '0120', '0138']],
		'PHPStan\Type\Php\JsonThrowTypeExtension' => [['099']],
		'PHPStan\Type\Php\SimpleXMLElementAsXMLMethodReturnTypeExtension' => [['0100']],
		'PHPStan\Type\Php\ArraySearchFunctionDynamicReturnTypeExtension' => [['0101']],
		'PHPStan\Type\Php\InArrayFunctionTypeSpecifyingExtension' => [['0102']],
		'PHPStan\Type\Php\MbSubstituteCharacterDynamicReturnTypeExtension' => [['0103']],
		'PHPStan\Type\Php\AbsFunctionDynamicReturnTypeExtension' => [['0104']],
		'PHPStan\Type\Php\ArrayFillKeysFunctionReturnTypeExtension' => [['0105']],
		'PHPStan\Type\MethodTypeSpecifyingExtension' => [
			['0106', '0723', '0724', '0725', '0726', '0728', '0736', '0741', '0761'],
		],
		'PHPStan\Type\Php\ReflectionClassIsSubclassOfTypeSpecifyingExtension' => [['0106']],
		'PHPStan\Type\Php\ClosureBindDynamicReturnTypeExtension' => [['0107']],
		'PHPStan\Type\Php\StrPadFunctionReturnTypeExtension' => [['0108']],
		'PHPStan\Type\Php\StrWordCountFunctionDynamicReturnTypeExtension' => [['0109']],
		'PHPStan\Type\Php\PregMatchTypeSpecifyingExtension' => [['0110']],
		'PHPStan\Type\Php\CountFunctionReturnTypeExtension' => [['0111']],
		'PHPStan\Type\Php\ArrayIntersectKeyFunctionReturnTypeExtension' => [['0112']],
		'PHPStan\Type\Php\ArrayFilterFunctionReturnTypeHelper' => [['0113']],
		'PHPStan\Type\Php\ArrayMapFunctionReturnTypeExtension' => [['0114']],
		'PHPStan\Type\Php\ArrayChangeKeyCaseFunctionReturnTypeExtension' => [['0115']],
		'PHPStan\Type\Php\ArrayKeysFunctionDynamicReturnTypeExtension' => [['0116']],
		'PHPStan\Type\Php\ArrayReverseFunctionReturnTypeExtension' => [['0117']],
		'PHPStan\Type\Php\CompactFunctionReturnTypeExtension' => [['0118']],
		'PHPStan\Type\Php\ArrayFlipFunctionReturnTypeExtension' => [['0119']],
		'PHPStan\Type\Php\AssertThrowTypeExtension' => [['0120']],
		'PHPStan\Type\Php\DateTimeConstructorThrowTypeExtension' => [['0121']],
		'PHPStan\Type\Php\ReflectionMethodConstructorThrowTypeExtension' => [['0122']],
		'PHPStan\Type\Php\ArrayReplaceFunctionReturnTypeExtension' => [['0123']],
		'PHPStan\Type\Php\ReflectionPropertyConstructorThrowTypeExtension' => [['0124']],
		'PHPStan\Type\Php\StatDynamicReturnTypeExtension' => [['0125']],
		'PHPStan\Type\Php\DateFunctionReturnTypeExtension' => [['0126']],
		'PHPStan\Type\Php\ArrayCurrentDynamicReturnTypeExtension' => [['0127']],
		'PHPStan\Type\Php\GetParentClassDynamicFunctionReturnTypeExtension' => [['0128']],
		'PHPStan\Type\Php\FunctionExistsFunctionTypeSpecifyingExtension' => [['0129']],
		'PHPStan\Type\Php\CountFunctionTypeSpecifyingExtension' => [['0130']],
		'PHPStan\Type\Php\HighlightStringDynamicReturnTypeExtension' => [['0131']],
		'PHPStan\Type\Php\DateFormatMethodReturnTypeExtension' => [['0132']],
		'PHPStan\Type\Php\StrSplitFunctionReturnTypeExtension' => [['0133']],
		'PHPStan\Type\Php\ArgumentBasedFunctionReturnTypeExtension' => [['0134']],
		'PHPStan\Type\Php\StrTokFunctionReturnTypeExtension' => [['0135']],
		'PHPStan\Type\Php\DsMapDynamicMethodThrowTypeExtension' => [['0136']],
		'PHPStan\Type\Php\PropertyExistsTypeSpecifyingExtension' => [['0137']],
		'PHPStan\Type\Php\IntdivThrowTypeExtension' => [['0138']],
		'PHPStan\Type\Php\ArrayPointerFunctionsDynamicReturnTypeExtension' => [['0139']],
		'PHPStan\Type\Php\ArrayColumnHelper' => [['0140']],
		'PHPStan\Type\Php\ArrayPopFunctionReturnTypeExtension' => [['0141']],
		'PHPStan\Type\Php\ImplodeFunctionReturnTypeExtension' => [['0142']],
		'PHPStan\Type\Php\PathinfoFunctionDynamicReturnTypeExtension' => [['0143']],
		'PHPStan\Type\Php\ThrowableReturnTypeExtension' => [['0144']],
		'PHPStan\Type\Php\DioStatDynamicFunctionReturnTypeExtension' => [['0145']],
		'PHPStan\Type\Php\CurlGetinfoFunctionDynamicReturnTypeExtension' => [['0146']],
		'PHPStan\Type\Php\StrIncrementDecrementFunctionReturnTypeExtension' => [['0147']],
		'PHPStan\Type\Php\ParseUrlFunctionDynamicReturnTypeExtension' => [['0148']],
		'PHPStan\Type\Php\DateIntervalFormatDynamicReturnTypeExtension' => [['0149']],
		'PHPStan\Type\Php\IdateFunctionReturnTypeExtension' => [['0150']],
		'PHPStan\Type\Php\ArraySearchFunctionTypeSpecifyingExtension' => [['0151']],
		'PHPStan\Type\Php\MicrotimeFunctionReturnTypeExtension' => [['0152']],
		'PHPStan\Type\Php\FilterFunctionReturnTypeHelper' => [['0153']],
		'PHPStan\Type\Php\ClassImplementsFunctionReturnTypeExtension' => [['0154']],
		'PHPStan\Type\Php\HrtimeFunctionReturnTypeExtension' => [['0155']],
		'PHPStan\Type\Php\DatePeriodConstructorReturnTypeExtension' => [['0156']],
		'PHPStan\Type\Php\SprintfFunctionDynamicReturnTypeExtension' => [['0157']],
		'PHPStan\Type\Php\IsSubclassOfFunctionTypeSpecifyingExtension' => [['0158']],
		'PHPStan\Type\Php\FilterVarArrayDynamicReturnTypeExtension' => [['0159']],
		'PHPStan\Type\Php\TriggerErrorDynamicReturnTypeExtension' => [['0160']],
		'PHPStan\Type\Php\PregSplitDynamicReturnTypeExtension' => [['0161']],
		'PHPStan\Type\Php\BackedEnumFromMethodDynamicReturnTypeExtension' => [['0162']],
		'PHPStan\Type\Php\FilterVarDynamicReturnTypeExtension' => [['0163']],
		'PHPStan\Type\Php\ExplodeFunctionDynamicReturnTypeExtension' => [['0164']],
		'PHPStan\Type\Php\StrlenFunctionReturnTypeExtension' => [['0165']],
		'PHPStan\Type\Php\ArrayPadDynamicReturnTypeExtension' => [['0166']],
		'PHPStan\Type\Php\GetDefinedVarsFunctionReturnTypeExtension' => [['0167']],
		'PHPStan\Type\Php\ArrayKeyFirstDynamicReturnTypeExtension' => [['0168']],
		'PHPStan\Type\Php\JsonThrowOnErrorDynamicReturnTypeExtension' => [['0169']],
		'PHPStan\Type\Php\ConstantFunctionReturnTypeExtension' => [['0170']],
		'PHPStan\Type\Php\IsIterableFunctionTypeSpecifyingExtension' => [['0171']],
		'PHPStan\Type\Php\RangeFunctionReturnTypeExtension' => [['0172']],
		'PHPStan\Type\Php\IsArrayFunctionTypeSpecifyingExtension' => [['0173']],
		'PHPStan\Type\Php\ArraySumFunctionDynamicReturnTypeExtension' => [['0174']],
		'PHPStan\Type\FunctionParameterClosureTypeExtension' => [['0175']],
		'PHPStan\Type\Php\PregReplaceCallbackClosureTypeExtension' => [['0175']],
		'PHPStan\Type\Php\StrvalFamilyFunctionReturnTypeExtension' => [['0176']],
		'PHPStan\Type\BitwiseFlagHelper' => [['0177']],
		'PHPStan\Type\Constant\OversizedArrayBuilder' => [['0178']],
		'PHPStan\Type\Regex\RegexGroupParser' => [['0179']],
		'PHPStan\Type\Regex\RegexExpressionHelper' => [['0180']],
		'PHPStan\Fixable\Patcher' => [['0181']],
		'PHPStan\Fixable\PhpDoc\PhpDocEditor' => [['0182']],
		'PHPStan\Reflection\InitializerExprTypeResolver' => [['0183']],
		'PHPStan\Reflection\ConstructorsHelper' => [['0184']],
		'PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumDynamicReturnTypeExtension' => [['0185']],
		'PHPStan\Reflection\BetterReflection\SourceStubber\ReflectionSourceStubberFactory' => [['0186']],
		'PHPStan\Reflection\BetterReflection\SourceStubber\PhpStormStubsSourceStubberFactory' => [['0187']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocatorRepository' => [['0188']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedDirectorySourceLocatorRepository' => [['0189']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedDirectorySourceLocatorFactory' => [['0190']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\FileNodesFetcher' => [['0191']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\ComposerJsonAndInstalledJsonSourceLocatorMaker' => [['0192']],
		'PHPStan\BetterReflection\Reflector\Reflector' => [
			0 => ['betterReflectionReflector'],
			2 => [1 => 'originalBetterReflectionReflector', 'nodeScopeResolverReflector'],
		],
		'PHPStan\Reflection\BetterReflection\Reflector\MemoizingReflector' => [
			0 => ['betterReflectionReflector'],
			2 => [1 => 'nodeScopeResolverReflector'],
		],
		'PHPStan\Reflection\BetterReflection\BetterReflectionSourceLocatorFactory' => [['0193']],
		'PHPStan\Reflection\Deprecation\DeprecationProvider' => [['0194']],
		'PHPStan\Reflection\SignatureMap\NativeFunctionReflectionProvider' => [['0195']],
		'PHPStan\Reflection\SignatureMap\SignatureMapParser' => [['0196']],
		'PHPStan\Reflection\SignatureMap\SignatureMapProvider' => [['0199'], ['0197', '0200']],
		'PHPStan\Reflection\SignatureMap\FunctionSignatureMapProvider' => [['0197']],
		'PHPStan\Reflection\SignatureMap\SignatureMapProviderFactory' => [['0198']],
		'PHPStan\Reflection\SignatureMap\Php8SignatureMapProvider' => [['0200']],
		'PHPStan\Reflection\AllowedSubTypesClassReflectionExtension' => [['0201', '0202']],
		'PHPStan\Reflection\Php\SealedAllowedSubTypesClassReflectionExtension' => [['0201']],
		'PHPStan\Reflection\Php\EnumAllowedSubTypesClassReflectionExtension' => [['0202']],
		'PHPStan\Reflection\AttributeReflectionFactory' => [['0203']],
		'PHPStan\Reflection\ReflectionProvider\ReflectionProviderFactory' => [['reflectionProviderFactory']],
		'PHPStan\Reflection\ReflectionProvider\ReflectionProviderProvider' => [['0204']],
		'PHPStan\Reflection\ReflectionProvider\LazyReflectionProviderProvider' => [['0204']],
		'PHPStan\Diagnose\DiagnoseExtension' => [0 => ['0205', '0757'], 2 => [1 => 'phpstanDiagnoseExtension']],
		'PHPStan\Parallel\Scheduler' => [['0205']],
		'PHPStan\Parallel\ParallelAnalyser' => [['0206']],
		'PHPStan\Dependency\DependencyResolver' => [['0207']],
		'PHPStan\Dependency\ExportedNodeResolver' => [['0208']],
		'PHPStan\Dependency\ExportedNodeFetcher' => [['0209']],
		'PHPStan\File\RelativePathHelper' => [
			0 => ['relativePathHelper'],
			2 => [1 => 'simpleRelativePathHelper', 'parentDirectoryRelativePathHelper'],
		],
		'PHPStan\File\FuzzyRelativePathHelper' => [['relativePathHelper']],
		'PHPStan\File\FileExcluderFactory' => [['0210']],
		'PHPStan\File\FileHelper' => [['0211']],
		'PHPStan\File\FileMonitor' => [['0212']],
		'PHPStan\Process\CpuCoreCounter' => [['0213']],
		'PHPStan\DependencyInjection\Type\ParameterClosureTypeExtensionProvider' => [['0214']],
		'PHPStan\DependencyInjection\Type\LazyParameterClosureTypeExtensionProvider' => [['0214']],
		'PHPStan\DependencyInjection\Type\DynamicReturnTypeExtensionRegistryProvider' => [['0215']],
		'PHPStan\DependencyInjection\Type\LazyDynamicReturnTypeExtensionRegistryProvider' => [['0215']],
		'PHPStan\DependencyInjection\Type\ParameterOutTypeExtensionProvider' => [['0216']],
		'PHPStan\DependencyInjection\Type\LazyParameterOutTypeExtensionProvider' => [['0216']],
		'PHPStan\DependencyInjection\Type\DynamicThrowTypeExtensionProvider' => [['0217']],
		'PHPStan\DependencyInjection\Type\LazyDynamicThrowTypeExtensionProvider' => [['0217']],
		'PHPStan\DependencyInjection\Type\OperatorTypeSpecifyingExtensionRegistryProvider' => [['0218']],
		'PHPStan\DependencyInjection\Type\LazyOperatorTypeSpecifyingExtensionRegistryProvider' => [['0218']],
		'PHPStan\DependencyInjection\Type\ExpressionTypeResolverExtensionRegistryProvider' => [['0219']],
		'PHPStan\DependencyInjection\Type\LazyExpressionTypeResolverExtensionRegistryProvider' => [['0219']],
		'PHPStan\DependencyInjection\Type\ParameterClosureThisExtensionProvider' => [['0220']],
		'PHPStan\DependencyInjection\Type\LazyParameterClosureThisExtensionProvider' => [['0220']],
		'PHPStan\DependencyInjection\DerivativeContainerFactory' => [['0221']],
		'PHPStan\DependencyInjection\Reflection\ClassReflectionExtensionRegistryProvider' => [['0222']],
		'PHPStan\DependencyInjection\Reflection\LazyClassReflectionExtensionRegistryProvider' => [['0222']],
		'PHPStan\DependencyInjection\Container' => [['0223'], ['0224']],
		'PHPStan\DependencyInjection\MemoizingContainer' => [['0223']],
		'PHPStan\DependencyInjection\Nette\NetteContainer' => [['0224']],
		'PHPStan\Broker\AnonymousClassNameHelper' => [['0225']],
		'PhpParser\PrettyPrinter\Standard' => [1 => ['0226']],
		'PhpParser\PrettyPrinterAbstract' => [1 => ['0226']],
		'PhpParser\PrettyPrinter' => [1 => ['0226']],
		'PHPStan\Node\Printer\Printer' => [['0226']],
		'PHPStan\Node\Printer\ExprPrinter' => [['0227']],
		'PHPStan\Analyser\ConstantResolver' => [['0228']],
		'PHPStan\Analyser\TypeSpecifierFactory' => [['typeSpecifierFactory']],
		'PHPStan\Analyser\AnalyserResultFinalizer' => [['0229']],
		'PHPStan\Analyser\RuleErrorTransformer' => [['0230']],
		'PHPStan\Analyser\ResultCache\ResultCacheClearer' => [['0231']],
		'PHPStan\Analyser\LocalIgnoresProcessor' => [['0232']],
		'PHPStan\Analyser\Analyser' => [['0233']],
		'PHPStan\Analyser\Ignore\IgnoreLexer' => [['0234']],
		'PHPStan\Analyser\Ignore\IgnoredErrorHelper' => [['0235']],
		'PHPStan\Analyser\IgnoreErrorExtensionProvider' => [['0236']],
		'PHPStan\Analyser\ConstantResolverFactory' => [['0237']],
		'PHPStan\Analyser\NodeScopeResolver' => [['0238']],
		'PHPStan\Analyser\InternalScopeFactory' => [['0239']],
		'PHPStan\Analyser\LazyInternalScopeFactory' => [['0239']],
		'PHPStan\Analyser\TypeSpecifier' => [['typeSpecifier']],
		'PHPStan\Analyser\ScopeFactory' => [['0240']],
		'PHPStan\Analyser\FileAnalyser' => [['0241']],
		'PHPStan\Analyser\RicherScopeGetTypeHelper' => [['0242']],
		'PHPStan\PhpDoc\StubFilesProvider' => [['0243']],
		'PHPStan\PhpDoc\DefaultStubFilesProvider' => [['0243']],
		'PHPStan\PhpDoc\StubFilesExtension' => [['0244', '0246', '0247', '0250', '0756']],
		'PHPStan\PhpDoc\ReflectionEnumStubFilesExtension' => [['0244']],
		'PHPStan\PhpDoc\StubValidator' => [['0245']],
		'PHPStan\PhpDoc\JsonValidateStubFilesExtension' => [['0246']],
		'PHPStan\PhpDoc\ReflectionClassStubFilesExtension' => [['0247']],
		'PHPStan\PhpDoc\PhpDocInheritanceResolver' => [['0248']],
		'PHPStan\PhpDoc\ConstExprNodeResolver' => [['0249']],
		'PHPStan\PhpDoc\SocketSelectStubFilesExtension' => [['0250']],
		'PHPStan\PhpDoc\TypeNodeResolver' => [['0251']],
		'PHPStan\PhpDoc\TypeNodeResolverExtensionRegistryProvider' => [['0252']],
		'PHPStan\PhpDoc\LazyTypeNodeResolverExtensionRegistryProvider' => [['0252']],
		'PHPStan\PhpDoc\PhpDocNodeResolver' => [['0253']],
		'PHPStan\PhpDoc\TypeStringResolver' => [['0254']],
		'PHPStan\PhpDoc\StubPhpDocProvider' => [['stubPhpDocProvider']],
		'PHPStan\PhpDoc\PhpDocStringResolver' => [['0255']],
		'PhpParser\NodeVisitorAbstract' => [
			[
				'0256',
				'0257',
				'0258',
				'0259',
				'0260',
				'0261',
				'0262',
				'0263',
				'0264',
				'0265',
				'0266',
				'0267',
				'0268',
				'0269',
				'0270',
				'0271',
				'0272',
				'0273',
				'0274',
				'0275',
				'0277',
				'0278',
				'0668',
				'0677',
				'0678',
			],
		],
		'PhpParser\NodeVisitor' => [
			[
				'0256',
				'0257',
				'0258',
				'0259',
				'0260',
				'0261',
				'0262',
				'0263',
				'0264',
				'0265',
				'0266',
				'0267',
				'0268',
				'0269',
				'0270',
				'0271',
				'0272',
				'0273',
				'0274',
				'0275',
				'0277',
				'0278',
				'0668',
				'0677',
				'0678',
			],
		],
		'PHPStan\Parser\ArrayFindArgVisitor' => [['0256']],
		'PHPStan\Parser\VariadicMethodsVisitor' => [['0257']],
		'PHPStan\Parser\ImmediatelyInvokedClosureVisitor' => [['0258']],
		'PHPStan\Parser\StandaloneThrowExprVisitor' => [['0259']],
		'PHPStan\Parser\ArrayWalkArgVisitor' => [['0260']],
		'PHPStan\Parser\ClosureBindToVarVisitor' => [['0261']],
		'PHPStan\Parser\ArrayFilterArgVisitor' => [['0262']],
		'PHPStan\Parser\ClosureArgVisitor' => [['0263']],
		'PHPStan\Parser\ImplodeArgVisitor' => [['0264']],
		'PHPStan\Parser\DeclarePositionVisitor' => [['0265']],
		'PHPStan\Parser\ClosureBindArgVisitor' => [['0266']],
		'PHPStan\Parser\LastConditionVisitor' => [['0267']],
		'PHPStan\Parser\TypeTraverserInstanceofVisitor' => [['0268']],
		'PHPStan\Parser\AnonymousClassVisitor' => [['0269']],
		'PHPStan\Parser\ArrayMapArgVisitor' => [['0270']],
		'PHPStan\Parser\MagicConstantParamDefaultVisitor' => [['0271']],
		'PHPStan\Parser\ArrowFunctionArgVisitor' => [['0272']],
		'PHPStan\Parser\TryCatchTypeVisitor' => [['0273']],
		'PHPStan\Parser\ParentStmtTypesVisitor' => [['0274']],
		'PHPStan\Parser\CurlSetOptArgVisitor' => [['0275']],
		'PHPStan\Parser\LexerFactory' => [['0276']],
		'PHPStan\Parser\NewAssignedToPropertyVisitor' => [['0277']],
		'PHPStan\Parser\VariadicFunctionsVisitor' => [['0278']],
		'PHPStan\Php\ComposerPhpVersionFactory' => [['0279']],
		'PHPStan\Php\PhpVersionFactoryFactory' => [['0280']],
		'PHPStan\Php\PhpVersionFactory' => [['0281']],
		'PHPStan\Php\PhpVersion' => [['0282']],
		'PHPStan\Cache\Cache' => [['0283']],
		'PHPStan\Rules\Classes\LocalTypeAliasesCheck' => [['0284']],
		'PHPStan\Rules\Classes\ConsistentConstructorHelper' => [['0285']],
		'PHPStan\Rules\Classes\MethodTagCheck' => [['0286']],
		'PHPStan\Rules\Classes\MixinCheck' => [['0287']],
		'PHPStan\Rules\Classes\PropertyTagCheck' => [['0288']],
		'PHPStan\Rules\Debug\DumpNativeTypeRule' => [['0289']],
		'PHPStan\Rules\Debug\DebugScopeRule' => [['0290']],
		'PHPStan\Rules\Debug\DumpTypeRule' => [['0291']],
		'PHPStan\Rules\Debug\FileAssertRule' => [['0292']],
		'PHPStan\Rules\Debug\DumpPhpDocTypeRule' => [['0293']],
		'PHPStan\Rules\Pure\FunctionPurityCheck' => [['0294']],
		'PHPStan\Rules\ClassNameCheck' => [['0295']],
		'PHPStan\Rules\Constants\AlwaysUsedClassConstantsExtensionProvider' => [['0296']],
		'PHPStan\Rules\Constants\LazyAlwaysUsedClassConstantsExtensionProvider' => [['0296']],
		'PHPStan\Rules\ParameterCastableToStringCheck' => [['0297']],
		'PHPStan\Rules\NullsafeCheck' => [['0298']],
		'PHPStan\Rules\AttributesCheck' => [['0299']],
		'PHPStan\Rules\Exceptions\ExceptionTypeResolver' => [1 => ['0300'], [1 => 'exceptionTypeResolver']],
		'PHPStan\Rules\Exceptions\DefaultExceptionTypeResolver' => [['0300']],
		'PHPStan\Rules\Exceptions\TooWideThrowTypeCheck' => [['0301']],
		'PHPStan\Rules\Exceptions\MissingCheckedExceptionInThrowsCheck' => [['0302']],
		'PHPStan\Rules\IssetCheck' => [['0303']],
		'PHPStan\Rules\Playground\NeverRuleHelper' => [['0304']],
		'PHPStan\Rules\FunctionDefinitionCheck' => [['0305']],
		'PHPStan\Rules\Registry' => [['registry']],
		'PHPStan\Rules\LazyRegistry' => [['registry']],
		'PHPStan\Rules\TooWideTypehints\TooWideTypeCheck' => [['0306']],
		'PHPStan\Rules\TooWideTypehints\TooWideParameterOutTypeCheck' => [['0307']],
		'PHPStan\Rules\Api\ApiRuleHelper' => [['0308']],
		'PHPStan\Rules\Functions\PrintfHelper' => [['0309']],
		'PHPStan\Rules\ClassForbiddenNameCheck' => [['0310']],
		'PHPStan\Rules\Properties\PropertyDescriptor' => [['0311']],
		'PHPStan\Rules\Properties\PropertyReflectionFinder' => [['0312']],
		'PHPStan\Rules\Properties\ReadWritePropertiesExtensionProvider' => [['0313']],
		'PHPStan\Rules\Properties\LazyReadWritePropertiesExtensionProvider' => [['0313']],
		'PHPStan\Rules\Properties\AccessPropertiesCheck' => [['0314']],
		'PHPStan\Rules\FunctionReturnTypeCheck' => [['0315']],
		'PHPStan\Rules\FunctionCallParametersCheck' => [['0316']],
		'PHPStan\Rules\MissingTypehintCheck' => [['0317']],
		'PHPStan\Rules\RuleLevelHelper' => [['0318']],
		'PHPStan\Rules\InternalTag\RestrictedInternalUsageHelper' => [['0319']],
		'PHPStan\Rules\ClassCaseSensitivityCheck' => [['0320']],
		'PHPStan\Rules\UnusedFunctionParametersCheck' => [['0321']],
		'PHPStan\Rules\Arrays\NonexistentOffsetInArrayDimFetchCheck' => [['0322']],
		'PHPStan\Rules\Methods\MethodParameterComparisonHelper' => [['0323']],
		'PHPStan\Rules\Methods\MethodVisibilityComparisonHelper' => [['0324']],
		'PHPStan\Rules\Methods\AlwaysUsedMethodExtensionProvider' => [['0325']],
		'PHPStan\Rules\Methods\LazyAlwaysUsedMethodExtensionProvider' => [['0325']],
		'PHPStan\Rules\Methods\StaticMethodCallCheck' => [['0326']],
		'PHPStan\Rules\Methods\MethodPrototypeFinder' => [['0327']],
		'PHPStan\Rules\Methods\MethodCallCheck' => [['0328']],
		'PHPStan\Rules\RestrictedUsage\RestrictedStaticMethodUsageRule' => [['0329']],
		'PHPStan\Rules\RestrictedUsage\RestrictedPropertyUsageRule' => [['0330']],
		'PHPStan\Rules\RestrictedUsage\RestrictedFunctionUsageRule' => [['0331']],
		'PHPStan\Rules\RestrictedUsage\RestrictedMethodCallableUsageRule' => [['0332']],
		'PHPStan\Rules\RestrictedUsage\RestrictedMethodUsageRule' => [['0333']],
		'PHPStan\Rules\RestrictedUsage\RestrictedUsageOfDeprecatedStringCastRule' => [['0334']],
		'PHPStan\Rules\RestrictedUsage\RestrictedFunctionCallableUsageRule' => [['0335']],
		'PHPStan\Rules\RestrictedUsage\RestrictedClassConstantUsageRule' => [['0336']],
		'PHPStan\Rules\RestrictedUsage\RestrictedStaticPropertyUsageRule' => [['0337']],
		'PHPStan\Rules\RestrictedUsage\RestrictedStaticMethodCallableUsageRule' => [['0338']],
		'PHPStan\Rules\PhpDoc\ConditionalReturnTypeRuleHelper' => [['0339']],
		'PHPStan\Rules\PhpDoc\RequireExtendsCheck' => [['0340']],
		'PHPStan\Rules\PhpDoc\IncompatiblePhpDocTypeCheck' => [['0341']],
		'PHPStan\Rules\PhpDoc\VarTagTypeRuleHelper' => [['0342']],
		'PHPStan\Rules\PhpDoc\UnresolvableTypeHelper' => [['0343']],
		'PHPStan\Rules\PhpDoc\AssertRuleHelper' => [['0344']],
		'PHPStan\Rules\PhpDoc\GenericCallableRuleHelper' => [['0345']],
		'PHPStan\Rules\Comparison\ConstantConditionRuleHelper' => [['0346']],
		'PHPStan\Rules\Comparison\ImpossibleCheckTypeHelper' => [['0347']],
		'PHPStan\Rules\Generics\TemplateTypeCheck' => [['0348']],
		'PHPStan\Rules\Generics\CrossCheckInterfacesHelper' => [['0349']],
		'PHPStan\Rules\Generics\GenericObjectTypeCheck' => [['0350']],
		'PHPStan\Rules\Generics\MethodTagTemplateTypeCheck' => [['0351']],
		'PHPStan\Rules\Generics\VarianceCheck' => [['0352']],
		'PHPStan\Rules\Generics\GenericAncestorsCheck' => [['0353']],
		'PHPStan\Collectors\RegistryFactory' => [['0354']],
		'PHPStan\Collectors\Registry' => [['0355']],
		'PHPStan\Reflection\ReflectionProvider' => [0 => ['reflectionProvider'], 2 => ['betterReflectionProvider']],
		'PHPStan\Reflection\BetterReflection\BetterReflectionProvider' => [2 => ['betterReflectionProvider']],
		'PHPStan\File\SimpleRelativePathHelper' => [2 => ['simpleRelativePathHelper']],
		'PHPStan\File\ParentDirectoryRelativePathHelper' => [2 => ['parentDirectoryRelativePathHelper']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedPsrAutoloaderLocatorFactory' => [['0356']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocatorFactory' => [['0357']],
		'PHPStan\Reflection\FunctionReflectionFactory' => [['0358']],
		'PHPStan\Reflection\Php\PhpMethodReflectionFactory' => [['0359']],
		'PHPStan\File\FileExcluderRawFactory' => [['0360']],
		'PHPStan\Analyser\ResultCache\ResultCacheManagerFactory' => [['0361']],
		'PHPStan\Rules\Classes\AccessPrivateConstantThroughStaticRule' => [['0362']],
		'PHPStan\Rules\Classes\InstantiationRule' => [['0363']],
		'PHPStan\Rules\Classes\RequireExtendsRule' => [['0364']],
		'PHPStan\Rules\Classes\InstantiationCallableRule' => [['0365']],
		'PHPStan\Rules\Classes\ExistingClassInTraitUseRule' => [['0366']],
		'PHPStan\Rules\Classes\PropertyTagTraitUseRule' => [['0367']],
		'PHPStan\Rules\Classes\ExistingClassesInInterfaceExtendsRule' => [['0368']],
		'PHPStan\Rules\Classes\InvalidPromotedPropertiesRule' => [['0369']],
		'PHPStan\Rules\Classes\LocalTypeTraitUseAliasesRule' => [['0370']],
		'PHPStan\Rules\Classes\NonClassAttributeClassRule' => [['0371']],
		'PHPStan\Rules\Classes\ClassConstantAttributesRule' => [['0372']],
		'PHPStan\Rules\Classes\EnumSanityRule' => [['0373']],
		'PHPStan\Rules\Classes\MixinRule' => [['0374']],
		'PHPStan\Rules\Classes\NewStaticRule' => [['0375']],
		'PHPStan\Rules\Classes\ClassConstantRule' => [['0376']],
		'PHPStan\Rules\Classes\DuplicateDeclarationRule' => [['0377']],
		'PHPStan\Rules\Classes\MixinTraitUseRule' => [['0378']],
		'PHPStan\Rules\Classes\MethodTagTraitRule' => [['0379']],
		'PHPStan\Rules\Classes\LocalTypeAliasesRule' => [['0380']],
		'PHPStan\Rules\Classes\LocalTypeTraitAliasesRule' => [['0381']],
		'PHPStan\Rules\Classes\PropertyTagTraitRule' => [['0382']],
		'PHPStan\Rules\Classes\MethodTagRule' => [['0383']],
		'PHPStan\Rules\Classes\ClassAttributesRule' => [['0384']],
		'PHPStan\Rules\Classes\RequireImplementsRule' => [['0385']],
		'PHPStan\Rules\Classes\UnusedConstructorParametersRule' => [['0386']],
		'PHPStan\Rules\Classes\ImpossibleInstanceOfRule' => [['0387']],
		'PHPStan\Rules\Classes\MethodTagTraitUseRule' => [['0388']],
		'PHPStan\Rules\Classes\ExistingClassInInstanceOfRule' => [['0389']],
		'PHPStan\Rules\Classes\TraitAttributeClassRule' => [['0390']],
		'PHPStan\Rules\Classes\ExistingClassInClassExtendsRule' => [['0391']],
		'PHPStan\Rules\Classes\ExistingClassesInClassImplementsRule' => [['0392']],
		'PHPStan\Rules\Classes\ExistingClassesInEnumImplementsRule' => [['0393']],
		'PHPStan\Rules\Classes\AllowedSubTypesRule' => [['0394']],
		'PHPStan\Rules\Classes\PropertyTagRule' => [['0395']],
		'PHPStan\Rules\Classes\ReadOnlyClassRule' => [['0396']],
		'PHPStan\Rules\Classes\MixinTraitRule' => [['0397']],
		'PHPStan\Rules\Traits\ConflictingTraitConstantsRule' => [['0398']],
		'PHPStan\Rules\Traits\ConstantsInTraitsRule' => [['0399']],
		'PHPStan\Rules\Traits\TraitAttributesRule' => [['0400']],
		'PHPStan\Rules\Traits\NotAnalysedTraitRule' => [['0401']],
		'PHPStan\Rules\Pure\PureFunctionRule' => [['0402']],
		'PHPStan\Rules\Pure\PureMethodRule' => [['0403']],
		'PHPStan\Rules\Types\InvalidTypesInUnionRule' => [['0404']],
		'PHPStan\Rules\Constants\MissingClassConstantTypehintRule' => [['0405']],
		'PHPStan\Rules\Constants\OverridingConstantRule' => [['0406']],
		'PHPStan\Rules\Constants\ValueAssignedToClassConstantRule' => [['0407']],
		'PHPStan\Rules\Constants\DynamicClassConstantFetchRule' => [['0408']],
		'PHPStan\Rules\Constants\ClassAsClassConstantRule' => [['0409']],
		'PHPStan\Rules\Constants\FinalConstantRule' => [['0410']],
		'PHPStan\Rules\Constants\MagicConstantContextRule' => [['0411']],
		'PHPStan\Rules\Constants\ConstantRule' => [['0412']],
		'PHPStan\Rules\Constants\NativeTypedClassConstantRule' => [['0413']],
		'PHPStan\Rules\Constants\FinalPrivateConstantRule' => [['0414']],
		'PHPStan\Rules\Cast\EchoRule' => [['0415']],
		'PHPStan\Rules\Cast\InvalidCastRule' => [['0416']],
		'PHPStan\Rules\Cast\VoidCastRule' => [['0417']],
		'PHPStan\Rules\Cast\PrintRule' => [['0418']],
		'PHPStan\Rules\Cast\UnsetCastRule' => [['0419']],
		'PHPStan\Rules\Cast\InvalidPartOfEncapsedStringRule' => [['0420']],
		'PHPStan\Rules\Namespaces\ExistingNamesInUseRule' => [['0421']],
		'PHPStan\Rules\Namespaces\ExistingNamesInGroupUseRule' => [['0422']],
		'PHPStan\Rules\Exceptions\ThrowsVoidMethodWithExplicitThrowPointRule' => [['0423']],
		'PHPStan\Rules\Exceptions\ThrowExpressionRule' => [['0424']],
		'PHPStan\Rules\Exceptions\CatchWithUnthrownExceptionRule' => [['0425']],
		'PHPStan\Rules\Exceptions\ThrowsVoidPropertyHookWithExplicitThrowPointRule' => [['0426']],
		'PHPStan\Rules\Exceptions\OverwrittenExitPointByFinallyRule' => [['0427']],
		'PHPStan\Rules\Exceptions\CaughtExceptionExistenceRule' => [['0428']],
		'PHPStan\Rules\Exceptions\ThrowExprTypeRule' => [['0429']],
		'PHPStan\Rules\Exceptions\ThrowsVoidFunctionWithExplicitThrowPointRule' => [['0430']],
		'PHPStan\Rules\Exceptions\NoncapturingCatchRule' => [['0431']],
		'PHPStan\Rules\Generators\YieldInGeneratorRule' => [['0432']],
		'PHPStan\Rules\Generators\YieldTypeRule' => [['0433']],
		'PHPStan\Rules\Generators\YieldFromTypeRule' => [['0434']],
		'PHPStan\Rules\DeadCode\UnusedPrivateMethodRule' => [['0435']],
		'PHPStan\Rules\DeadCode\CallToStaticMethodStatementWithoutImpurePointsRule' => [['0436']],
		'PHPStan\Rules\DeadCode\UnusedPrivatePropertyRule' => [['0437']],
		'PHPStan\Rules\DeadCode\CallToMethodStatementWithoutImpurePointsRule' => [['0438']],
		'PHPStan\Rules\DeadCode\CallToFunctionStatementWithoutImpurePointsRule' => [['0439']],
		'PHPStan\Rules\DeadCode\CallToConstructorStatementWithoutImpurePointsRule' => [['0440']],
		'PHPStan\Rules\DeadCode\UnreachableStatementRule' => [['0441']],
		'PHPStan\Rules\DeadCode\UnusedPrivateConstantRule' => [['0442']],
		'PHPStan\Rules\DeadCode\NoopRule' => [['0443']],
		'PHPStan\Rules\TooWideTypehints\TooWideFunctionParameterOutTypeRule' => [['0444']],
		'PHPStan\Rules\TooWideTypehints\TooWideArrowFunctionReturnTypehintRule' => [['0445']],
		'PHPStan\Rules\TooWideTypehints\TooWideMethodParameterOutTypeRule' => [['0446']],
		'PHPStan\Rules\TooWideTypehints\TooWidePropertyTypeRule' => [['0447']],
		'PHPStan\Rules\TooWideTypehints\TooWideMethodReturnTypehintRule' => [['0448']],
		'PHPStan\Rules\TooWideTypehints\TooWideFunctionReturnTypehintRule' => [['0449']],
		'PHPStan\Rules\TooWideTypehints\TooWideClosureReturnTypehintRule' => [['0450']],
		'PHPStan\Rules\Api\ApiInterfaceExtendsRule' => [['0451']],
		'PHPStan\Rules\Api\ApiClassImplementsRule' => [['0452']],
		'PHPStan\Rules\Api\RuntimeReflectionFunctionRule' => [['0453']],
		'PHPStan\Rules\Api\PhpStanNamespaceIn3rdPartyPackageRule' => [['0454']],
		'PHPStan\Rules\Api\GetTemplateTypeRule' => [['0455']],
		'PHPStan\Rules\Api\OldPhpParser4ClassRule' => [['0456']],
		'PHPStan\Rules\Api\ApiTraitUseRule' => [['0457']],
		'PHPStan\Rules\Api\ApiMethodCallRule' => [['0458']],
		'PHPStan\Rules\Api\ApiInstantiationRule' => [['0459']],
		'PHPStan\Rules\Api\ApiInstanceofRule' => [['0460']],
		'PHPStan\Rules\Api\RuntimeReflectionInstantiationRule' => [['0461']],
		'PHPStan\Rules\Api\ApiInstanceofTypeRule' => [['0462']],
		'PHPStan\Rules\Api\ApiClassConstFetchRule' => [['0463']],
		'PHPStan\Rules\Api\ApiClassExtendsRule' => [['0464']],
		'PHPStan\Rules\Api\NodeConnectingVisitorAttributesRule' => [['0465']],
		'PHPStan\Rules\Api\ApiStaticCallRule' => [['0466']],
		'PHPStan\Rules\Functions\PrintfParametersRule' => [['0467']],
		'PHPStan\Rules\Functions\ExistingClassesInTypehintsRule' => [['0468']],
		'PHPStan\Rules\Functions\IncompatibleDefaultParameterTypeRule' => [['0469']],
		'PHPStan\Rules\Functions\SortParameterCastableToStringRule' => [['0470']],
		'PHPStan\Rules\Functions\CallToFunctionStatementWithNoDiscardRule' => [['0471']],
		'PHPStan\Rules\Functions\InnerFunctionRule' => [['0472']],
		'PHPStan\Rules\Functions\ImplodeParameterCastableToStringRule' => [['0473']],
		'PHPStan\Rules\Functions\ArrowFunctionAttributesRule' => [['0474']],
		'PHPStan\Rules\Functions\MissingFunctionReturnTypehintRule' => [['0475']],
		'PHPStan\Rules\Functions\ClosureAttributesRule' => [['0476']],
		'PHPStan\Rules\Functions\FunctionAttributesRule' => [['0477']],
		'PHPStan\Rules\Functions\ArrowFunctionReturnTypeRule' => [['0478']],
		'PHPStan\Rules\Functions\ReturnNullsafeByRefRule' => [['0479']],
		'PHPStan\Rules\Functions\CallUserFuncRule' => [['0480']],
		'PHPStan\Rules\Functions\UnusedClosureUsesRule' => [['0481']],
		'PHPStan\Rules\Functions\VariadicParametersDeclarationRule' => [['0482']],
		'PHPStan\Rules\Functions\CallToFunctionParametersRule' => [['0483']],
		'PHPStan\Rules\Functions\MissingFunctionParameterTypehintRule' => [['0484']],
		'PHPStan\Rules\Functions\ParamAttributesRule' => [['0485']],
		'PHPStan\Rules\Functions\ArrayFilterRule' => [['0486']],
		'PHPStan\Rules\Functions\ExistingClassesInArrowFunctionTypehintsRule' => [['0487']],
		'PHPStan\Rules\Functions\InvalidLexicalVariablesInClosureUseRule' => [['0488']],
		'PHPStan\Rules\Functions\ReturnTypeRule' => [['0489']],
		'PHPStan\Rules\Functions\ParameterCastableToStringRule' => [['0490']],
		'PHPStan\Rules\Functions\CallToFunctionStatementWithoutSideEffectsRule' => [['0491']],
		'PHPStan\Rules\Functions\ArrowFunctionReturnNullsafeByRefRule' => [['0492']],
		'PHPStan\Rules\Functions\DefineParametersRule' => [['0493']],
		'PHPStan\Rules\Functions\UselessFunctionReturnValueRule' => [['0494']],
		'PHPStan\Rules\Functions\IncompatibleArrowFunctionDefaultParameterTypeRule' => [['0495']],
		'PHPStan\Rules\Functions\CallToNonExistentFunctionRule' => [['0496']],
		'PHPStan\Rules\Functions\FunctionCallableRule' => [['0497']],
		'PHPStan\Rules\Functions\ArrayValuesRule' => [['0498']],
		'PHPStan\Rules\Functions\PrintfArrayParametersRule' => [['0499']],
		'PHPStan\Rules\Functions\ClosureReturnTypeRule' => [['0500']],
		'PHPStan\Rules\Functions\IncompatibleClosureDefaultParameterTypeRule' => [['0501']],
		'PHPStan\Rules\Functions\RandomIntParametersRule' => [['0502']],
		'PHPStan\Rules\Functions\RedefinedParametersRule' => [['0503']],
		'PHPStan\Rules\Functions\CallCallablesRule' => [['0504']],
		'PHPStan\Rules\Functions\ExistingClassesInClosureTypehintsRule' => [['0505']],
		'PHPStan\Rules\Whitespace\FileWhitespaceRule' => [['0506']],
		'PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyRule' => [['0507']],
		'PHPStan\Rules\Properties\SetPropertyHookParameterRule' => [['0508']],
		'PHPStan\Rules\Properties\ExistingClassesInPropertyHookTypehintsRule' => [['0509']],
		'PHPStan\Rules\Properties\AccessPropertiesRule' => [['0510']],
		'PHPStan\Rules\Properties\MissingPropertyTypehintRule' => [['0511']],
		'PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyAssignRefRule' => [['0512']],
		'PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyAssignRule' => [['0513']],
		'PHPStan\Rules\Properties\GetNonVirtualPropertyHookReadRule' => [['0514']],
		'PHPStan\Rules\Properties\ReadOnlyPropertyAssignRule' => [['0515']],
		'PHPStan\Rules\Properties\PropertiesInInterfaceRule' => [['0516']],
		'PHPStan\Rules\Properties\ExistingClassesInPropertiesRule' => [['0517']],
		'PHPStan\Rules\Properties\InvalidCallablePropertyTypeRule' => [['0518']],
		'PHPStan\Rules\Properties\SetNonVirtualPropertyHookAssignRule' => [['0519']],
		'PHPStan\Rules\Properties\TypesAssignedToPropertiesRule' => [['0520']],
		'PHPStan\Rules\Properties\OverridingPropertyRule' => [['0521']],
		'PHPStan\Rules\Properties\DefaultValueTypesAssignedToPropertiesRule' => [['0522']],
		'PHPStan\Rules\Properties\PropertyHookAttributesRule' => [['0523']],
		'PHPStan\Rules\Properties\ReadingWriteOnlyPropertiesRule' => [['0524']],
		'PHPStan\Rules\Properties\MissingReadOnlyByPhpDocPropertyAssignRule' => [['0525']],
		'PHPStan\Rules\Properties\PropertyAssignRefRule' => [['0526']],
		'PHPStan\Rules\Properties\PropertyAttributesRule' => [['0527']],
		'PHPStan\Rules\Properties\AccessPropertiesInAssignRule' => [['0528']],
		'PHPStan\Rules\Properties\NullsafePropertyFetchRule' => [['0529']],
		'PHPStan\Rules\Properties\MissingReadOnlyPropertyAssignRule' => [['0530']],
		'PHPStan\Rules\Properties\ReadOnlyPropertyRule' => [['0531']],
		'PHPStan\Rules\Properties\WritingToReadOnlyPropertiesRule' => [['0532']],
		'PHPStan\Rules\Properties\PropertyInClassRule' => [['0533']],
		'PHPStan\Rules\Properties\AccessPrivatePropertyThroughStaticRule' => [['0534']],
		'PHPStan\Rules\Properties\ReadOnlyPropertyAssignRefRule' => [['0535']],
		'PHPStan\Rules\Properties\AccessStaticPropertiesInAssignRule' => [['0536']],
		'PHPStan\Rules\Properties\AccessStaticPropertiesRule' => [['0537']],
		'PHPStan\Rules\Ignore\IgnoreParseErrorRule' => [['0538']],
		'PHPStan\Rules\Missing\MissingReturnRule' => [['0539']],
		'PHPStan\Rules\Regexp\RegularExpressionPatternRule' => [['0540']],
		'PHPStan\Rules\Regexp\RegularExpressionQuotingRule' => [['0541']],
		'PHPStan\Rules\Names\UsedNamesRule' => [['0542']],
		'PHPStan\Rules\Arrays\DuplicateKeysInLiteralArraysRule' => [['0543']],
		'PHPStan\Rules\Arrays\NonexistentOffsetInArrayDimFetchRule' => [['0544']],
		'PHPStan\Rules\Arrays\IterableInForeachRule' => [['0545']],
		'PHPStan\Rules\Arrays\OffsetAccessWithoutDimForReadingRule' => [['0546']],
		'PHPStan\Rules\Arrays\InvalidKeyInArrayDimFetchRule' => [['0547']],
		'PHPStan\Rules\Arrays\OffsetAccessValueAssignmentRule' => [['0548']],
		'PHPStan\Rules\Arrays\ArrayUnpackingRule' => [['0549']],
		'PHPStan\Rules\Arrays\UnpackIterableInArrayRule' => [['0550']],
		'PHPStan\Rules\Arrays\OffsetAccessAssignOpRule' => [['0551']],
		'PHPStan\Rules\Arrays\DeadForeachRule' => [['0552']],
		'PHPStan\Rules\Arrays\InvalidKeyInArrayItemRule' => [['0553']],
		'PHPStan\Rules\Arrays\ArrayDestructuringRule' => [['0554']],
		'PHPStan\Rules\Arrays\OffsetAccessAssignmentRule' => [['0555']],
		'PHPStan\Rules\Methods\MissingMethodReturnTypehintRule' => [['0556']],
		'PHPStan\Rules\Methods\ExistingClassesInTypehintsRule' => [['0557']],
		'PHPStan\Rules\Methods\CallMethodsRule' => [['0558']],
		'PHPStan\Rules\Methods\IncompatibleDefaultParameterTypeRule' => [['0559']],
		'PHPStan\Rules\Methods\CallPrivateMethodThroughStaticRule' => [['0560']],
		'PHPStan\Rules\Methods\CallToMethodStatementWithoutSideEffectsRule' => [['0561']],
		'PHPStan\Rules\Methods\CallStaticMethodsRule' => [['0562']],
		'PHPStan\Rules\Methods\AbstractMethodInNonAbstractClassRule' => [['0563']],
		'PHPStan\Rules\Methods\ConstructorReturnTypeRule' => [['0564']],
		'PHPStan\Rules\Methods\ConsistentConstructorRule' => [['0565']],
		'PHPStan\Rules\Methods\MethodAttributesRule' => [['0566']],
		'PHPStan\Rules\Methods\AbstractPrivateMethodRule' => [['0567']],
		'PHPStan\Rules\Methods\NullsafeMethodCallRule' => [['0568']],
		'PHPStan\Rules\Methods\OverridingMethodRule' => [['0569']],
		'PHPStan\Rules\Methods\ReturnTypeRule' => [['0570']],
		'PHPStan\Rules\Methods\MethodVisibilityInInterfaceRule' => [['0571']],
		'PHPStan\Rules\Methods\MissingMethodSelfOutTypeRule' => [['0572']],
		'PHPStan\Rules\Methods\MissingMethodParameterTypehintRule' => [['0573']],
		'PHPStan\Rules\Methods\MissingMagicSerializationMethodsRule' => [['0574']],
		'PHPStan\Rules\Methods\MethodCallableRule' => [['0575']],
		'PHPStan\Rules\Methods\CallToStaticMethodStatementWithoutSideEffectsRule' => [['0576']],
		'PHPStan\Rules\Methods\StaticMethodCallableRule' => [['0577']],
		'PHPStan\Rules\Methods\FinalPrivateMethodRule' => [['0578']],
		'PHPStan\Rules\Methods\CallToStaticMethodStatementWithNoDiscardRule' => [['0579']],
		'PHPStan\Rules\Methods\MissingMethodImplementationRule' => [['0580']],
		'PHPStan\Rules\Methods\CallToMethodStatementWithNoDiscardRule' => [['0581']],
		'PHPStan\Rules\Methods\ConsistentConstructorDeclarationRule' => [['0582']],
		'PHPStan\Rules\Methods\CallToConstructorStatementWithoutSideEffectsRule' => [['0583']],
		'PHPStan\Rules\DateTimeInstantiationRule' => [['0584']],
		'PHPStan\Rules\Keywords\ContinueBreakInLoopRule' => [['0585']],
		'PHPStan\Rules\Keywords\DeclareStrictTypesRule' => [['0586']],
		'PHPStan\Rules\Keywords\RequireFileExistsRule' => [['0587']],
		'PHPStan\Rules\PhpDoc\InvalidThrowsPhpDocValueRule' => [['0588']],
		'PHPStan\Rules\PhpDoc\RequireImplementsDefinitionClassRule' => [['0589']],
		'PHPStan\Rules\PhpDoc\WrongVariableNameInVarTagRule' => [['0590']],
		'PHPStan\Rules\PhpDoc\InvalidPhpDocVarTagTypeRule' => [['0591']],
		'PHPStan\Rules\PhpDoc\IncompatibleClassConstantPhpDocTypeRule' => [['0592']],
		'PHPStan\Rules\PhpDoc\IncompatiblePhpDocTypeRule' => [['0593']],
		'PHPStan\Rules\PhpDoc\InvalidPhpDocTagValueRule' => [['0594']],
		'PHPStan\Rules\PhpDoc\RequireExtendsDefinitionTraitRule' => [['0595']],
		'PHPStan\Rules\PhpDoc\IncompatibleSelfOutTypeRule' => [['0596']],
		'PHPStan\Rules\PhpDoc\IncompatiblePropertyPhpDocTypeRule' => [['0597']],
		'PHPStan\Rules\PhpDoc\MethodConditionalReturnTypeRule' => [['0598']],
		'PHPStan\Rules\PhpDoc\InvalidPHPStanDocTagRule' => [['0599']],
		'PHPStan\Rules\PhpDoc\MethodAssertRule' => [['0600']],
		'PHPStan\Rules\PhpDoc\FunctionConditionalReturnTypeRule' => [['0601']],
		'PHPStan\Rules\PhpDoc\SealedDefinitionTraitRule' => [['0602']],
		'PHPStan\Rules\PhpDoc\RequireImplementsDefinitionTraitRule' => [['0603']],
		'PHPStan\Rules\PhpDoc\FunctionAssertRule' => [['0604']],
		'PHPStan\Rules\PhpDoc\IncompatibleParamImmediatelyInvokedCallableRule' => [['0605']],
		'PHPStan\Rules\PhpDoc\VarTagChangedExpressionTypeRule' => [['0606']],
		'PHPStan\Rules\PhpDoc\SealedDefinitionClassRule' => [['0607']],
		'PHPStan\Rules\PhpDoc\IncompatiblePropertyHookPhpDocTypeRule' => [['0608']],
		'PHPStan\Rules\PhpDoc\RequireExtendsDefinitionClassRule' => [['0609']],
		'PHPStan\Rules\Comparison\MatchExpressionRule' => [['0610']],
		'PHPStan\Rules\Comparison\WhileLoopAlwaysTrueConditionRule' => [['0611']],
		'PHPStan\Rules\Comparison\StrictComparisonOfDifferentTypesRule' => [['0612']],
		'PHPStan\Rules\Comparison\ImpossibleCheckTypeStaticMethodCallRule' => [['0613']],
		'PHPStan\Rules\Comparison\TernaryOperatorConstantConditionRule' => [['0614']],
		'PHPStan\Rules\Comparison\NumberComparisonOperatorsConstantConditionRule' => [['0615']],
		'PHPStan\Rules\Comparison\ElseIfConstantConditionRule' => [['0616']],
		'PHPStan\Rules\Comparison\WhileLoopAlwaysFalseConditionRule' => [['0617']],
		'PHPStan\Rules\Comparison\BooleanOrConstantConditionRule' => [['0618']],
		'PHPStan\Rules\Comparison\BooleanNotConstantConditionRule' => [['0619']],
		'PHPStan\Rules\Comparison\ConstantLooseComparisonRule' => [['0620']],
		'PHPStan\Rules\Comparison\UsageOfVoidMatchExpressionRule' => [['0621']],
		'PHPStan\Rules\Comparison\DoWhileLoopConstantConditionRule' => [['0622']],
		'PHPStan\Rules\Comparison\BooleanAndConstantConditionRule' => [['0623']],
		'PHPStan\Rules\Comparison\LogicalXorConstantConditionRule' => [['0624']],
		'PHPStan\Rules\Comparison\IfConstantConditionRule' => [['0625']],
		'PHPStan\Rules\Comparison\ImpossibleCheckTypeMethodCallRule' => [['0626']],
		'PHPStan\Rules\Comparison\ImpossibleCheckTypeFunctionCallRule' => [['0627']],
		'PHPStan\Rules\EnumCases\EnumCaseAttributesRule' => [['0628']],
		'PHPStan\Rules\Generics\ClassAncestorsRule' => [['0629']],
		'PHPStan\Rules\Generics\FunctionTemplateTypeRule' => [['0630']],
		'PHPStan\Rules\Generics\TraitTemplateTypeRule' => [['0631']],
		'PHPStan\Rules\Generics\ClassTemplateTypeRule' => [['0632']],
		'PHPStan\Rules\Generics\UsedTraitsRule' => [['0633']],
		'PHPStan\Rules\Generics\PropertyVarianceRule' => [['0634']],
		'PHPStan\Rules\Generics\EnumAncestorsRule' => [['0635']],
		'PHPStan\Rules\Generics\MethodTemplateTypeRule' => [['0636']],
		'PHPStan\Rules\Generics\EnumTemplateTypeRule' => [['0637']],
		'PHPStan\Rules\Generics\InterfaceAncestorsRule' => [['0638']],
		'PHPStan\Rules\Generics\InterfaceTemplateTypeRule' => [['0639']],
		'PHPStan\Rules\Generics\MethodTagTemplateTypeRule' => [['0640']],
		'PHPStan\Rules\Generics\MethodSignatureVarianceRule' => [['0641']],
		'PHPStan\Rules\Generics\MethodTagTemplateTypeTraitRule' => [['0642']],
		'PHPStan\Rules\Generics\FunctionSignatureVarianceRule' => [['0643']],
		'PHPStan\Rules\Variables\DefinedVariableRule' => [['0644']],
		'PHPStan\Rules\Variables\VariableCloningRule' => [['0645']],
		'PHPStan\Rules\Variables\IssetRule' => [['0646']],
		'PHPStan\Rules\Variables\ParameterOutAssignedTypeRule' => [['0647']],
		'PHPStan\Rules\Variables\CompactVariablesRule' => [['0648']],
		'PHPStan\Rules\Variables\EmptyRule' => [['0649']],
		'PHPStan\Rules\Variables\NullCoalesceRule' => [['0650']],
		'PHPStan\Rules\Variables\UnsetRule' => [['0651']],
		'PHPStan\Rules\Variables\ParameterOutExecutionEndTypeRule' => [['0652']],
		'PHPStan\Rules\Operators\InvalidUnaryOperationRule' => [['0653']],
		'PHPStan\Rules\Operators\InvalidIncDecOperationRule' => [['0654']],
		'PHPStan\Rules\Operators\InvalidBinaryOperationRule' => [['0655']],
		'PHPStan\Rules\Operators\InvalidComparisonOperationRule' => [['0656']],
		'PHPStan\Rules\Operators\InvalidAssignVarRule' => [['0657']],
		'PHPStan\Collectors\Collector' => [1 => ['0658', '0659', '0660', '0661', '0662', '0663', '0664', '0665', '0666']],
		'PHPStan\Rules\Traits\TraitDeclarationCollector' => [['0658']],
		'PHPStan\Rules\Traits\TraitUseCollector' => [['0659']],
		'PHPStan\Rules\DeadCode\PossiblyPureFuncCallCollector' => [['0660']],
		'PHPStan\Rules\DeadCode\MethodWithoutImpurePointsCollector' => [['0661']],
		'PHPStan\Rules\DeadCode\PossiblyPureStaticCallCollector' => [['0662']],
		'PHPStan\Rules\DeadCode\FunctionWithoutImpurePointsCollector' => [['0663']],
		'PHPStan\Rules\DeadCode\PossiblyPureNewCollector' => [['0664']],
		'PHPStan\Rules\DeadCode\PossiblyPureMethodCallCollector' => [['0665']],
		'PHPStan\Rules\DeadCode\ConstructorWithoutImpurePointsCollector' => [['0666']],
		'PhpParser\BuilderFactory' => [['0667']],
		'PhpParser\NodeVisitor\NameResolver' => [['0668']],
		'PHPStan\PhpDocParser\ParserConfig' => [['0669']],
		'PHPStan\PhpDocParser\Lexer\Lexer' => [['0670']],
		'PHPStan\PhpDocParser\Parser\TypeParser' => [['0671']],
		'PHPStan\PhpDocParser\Parser\ConstExprParser' => [['0672']],
		'PHPStan\PhpDocParser\Parser\PhpDocParser' => [['0673']],
		'PHPStan\PhpDocParser\Printer\Printer' => [['0674']],
		'PHPStan\BetterReflection\SourceLocator\SourceStubber\SourceStubber' => [1 => ['0675', '0676']],
		'PHPStan\BetterReflection\SourceLocator\SourceStubber\PhpStormStubsSourceStubber' => [['0675']],
		'PHPStan\BetterReflection\SourceLocator\SourceStubber\ReflectionSourceStubber' => [['0676']],
		'PHPStan\BetterReflection\Reflector\DefaultReflector' => [2 => ['originalBetterReflectionReflector']],
		'PHPStan\Dependency\ExportedNodeVisitor' => [['0677']],
		'PHPStan\Reflection\BetterReflection\SourceLocator\CachingVisitor' => [['0678']],
		'PHPStan\Reflection\Php\PhpClassReflectionExtension' => [['0679']],
		'PHPStan\Reflection\MethodsClassReflectionExtension' => [['0680', '0683', '0685', '0686']],
		'PHPStan\Reflection\Annotations\AnnotationsMethodsClassReflectionExtension' => [['0680']],
		'PHPStan\Reflection\Annotations\AnnotationsPropertiesClassReflectionExtension' => [['0681']],
		'PHPStan\Reflection\Php\UniversalObjectCratesClassReflectionExtension' => [['0682']],
		'PHPStan\Reflection\Mixin\MixinMethodsClassReflectionExtension' => [['0683']],
		'PHPStan\Reflection\Mixin\MixinPropertiesClassReflectionExtension' => [['0684']],
		'PHPStan\Reflection\Php\Soap\SoapClientMethodsClassReflectionExtension' => [['0685']],
		'PHPStan\Reflection\RequireExtension\RequireExtendsMethodsClassReflectionExtension' => [['0686']],
		'PHPStan\Reflection\RequireExtension\RequireExtendsPropertiesClassReflectionExtension' => [['0687']],
		'PHPStan\Rules\Methods\MethodSignatureRule' => [['0688']],
		'PHPStan\Diagnose\PHPStanDiagnoseExtension' => [2 => ['phpstanDiagnoseExtension']],
		'PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension' => [['0689', '0690', '0691', '0692', '0693']],
		'PHPStan\Type\Php\DateTimeModifyReturnTypeExtension' => [['0694', '0695']],
		'PHPStan\Reflection\PHPStan\NativeReflectionEnumReturnDynamicReturnTypeExtension' => [['0696', '0697']],
		'PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumCaseDynamicReturnTypeExtension' => [
			['0698', '0699'],
		],
		'PHPStan\Command\ErrorFormatter\JsonErrorFormatter' => [['errorFormatter.json', 'errorFormatter.prettyJson']],
		'PHPStan\File\FileExcluder' => [2 => ['fileExcluderAnalyse', 'fileExcluderScan']],
		'PHPStan\File\FileFinder' => [2 => ['fileFinderAnalyse', 'fileFinderScan']],
		'PHPStan\Cache\CacheStorage' => [2 => ['cacheStorage']],
		'PHPStan\Cache\FileCacheStorage' => [2 => ['cacheStorage']],
		'PHPStan\BetterReflection\SourceLocator\Type\SourceLocator' => [2 => ['betterReflectionSourceLocator']],
		'PHPStan\Parser\Parser' => [
			2 => [
				'php8Parser',
				'currentPhpVersionSimpleDirectParser',
				'currentPhpVersionSimpleParser',
				'currentPhpVersionRichParser',
				'pathRoutingParser',
				'defaultAnalysisParser',
				'freshStubParser',
				'stubParser',
			],
		],
		'PHPStan\Parser\SimpleParser' => [2 => ['php8Parser', 'currentPhpVersionSimpleDirectParser']],
		'PhpParser\Lexer' => [2 => ['php8Lexer', 'currentPhpVersionLexer']],
		'PhpParser\Lexer\Emulative' => [2 => ['php8Lexer']],
		'PhpParser\ParserAbstract' => [2 => ['php8PhpParser', 'currentPhpVersionPhpParser']],
		'PhpParser\Parser' => [2 => ['php8PhpParser', 'currentPhpVersionPhpParser', 'phpParserDecorator']],
		'PhpParser\Parser\Php8' => [2 => ['php8PhpParser']],
		'PHPStan\Parser\PhpParserFactory' => [2 => ['currentPhpVersionPhpParserFactory']],
		'PHPStan\Parser\CleaningParser' => [2 => ['currentPhpVersionSimpleParser']],
		'PHPStan\Parser\RichParser' => [2 => ['currentPhpVersionRichParser']],
		'PHPStan\Parser\PathRoutingParser' => [2 => ['pathRoutingParser']],
		'PHPStan\Parser\PhpParserDecorator' => [2 => ['phpParserDecorator']],
		'PHPStan\Parser\CachedParser' => [2 => ['defaultAnalysisParser', 'stubParser']],
		'PHPStan\Parser\StubParser' => [2 => ['freshStubParser']],
		'PHPStan\Rules\Exceptions\MissingCheckedExceptionInFunctionThrowsRule' => [['0700']],
		'PHPStan\Rules\Exceptions\MissingCheckedExceptionInMethodThrowsRule' => [['0701']],
		'PHPStan\Rules\Exceptions\MissingCheckedExceptionInPropertyHookThrowsRule' => [['0702']],
		'PHPStan\Rules\Properties\UninitializedPropertyRule' => [['0703']],
		'PHPStan\Rules\Classes\NewStaticInAbstractClassStaticMethodRule' => [['0704']],
		'PHPStan\Rules\RestrictedUsage\RestrictedClassConstantUsageExtension' => [['0705']],
		'PHPStan\Rules\InternalTag\RestrictedInternalClassConstantUsageExtension' => [['0705']],
		'PHPStan\Rules\RestrictedUsage\RestrictedClassNameUsageExtension' => [['0706']],
		'PHPStan\Rules\InternalTag\RestrictedInternalClassNameUsageExtension' => [['0706']],
		'PHPStan\Rules\RestrictedUsage\RestrictedFunctionUsageExtension' => [['0707']],
		'PHPStan\Rules\InternalTag\RestrictedInternalFunctionUsageExtension' => [['0707']],
		'PHPStan\Rules\RestrictedUsage\RestrictedPropertyUsageExtension' => [['0708']],
		'PHPStan\Rules\InternalTag\RestrictedInternalPropertyUsageExtension' => [['0708']],
		'PHPStan\Rules\RestrictedUsage\RestrictedMethodUsageExtension' => [['0709']],
		'PHPStan\Rules\InternalTag\RestrictedInternalMethodUsageExtension' => [['0709']],
		'PHPStan\Rules\Exceptions\TooWideFunctionThrowTypeRule' => [['0710']],
		'PHPStan\Rules\Exceptions\TooWideMethodThrowTypeRule' => [['0711']],
		'PHPStan\Rules\Exceptions\TooWidePropertyHookThrowTypeRule' => [['0712']],
		'PHPStan\Rules\Functions\ParameterCastableToNumberRule' => [['0713']],
		'PHPStan\Rules\Functions\PrintfParameterTypeRule' => [['0714']],
		'PHPStan\Symfony\ConsoleApplicationResolver' => [['0715']],
		'PHPStan\Symfony\ServiceMapFactory' => [['symfony.serviceMapFactory']],
		'PHPStan\Symfony\ServiceMap' => [['0716']],
		'PHPStan\Symfony\ParameterMapFactory' => [['symfony.parameterMapFactory']],
		'PHPStan\Symfony\ParameterMap' => [['0717']],
		'PHPStan\Symfony\MessageMapFactory' => [['symfony.messageMapFactory']],
		'PHPStan\Symfony\MessageMap' => [['0718']],
		'PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension' => [['0719', '0720', '0721', '0722']],
		'PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension' => [['0723', '0724', '0725', '0726']],
		'PHPStan\Type\Symfony\RequestDynamicReturnTypeExtension' => [['0727']],
		'PHPStan\Type\Symfony\RequestTypeSpecifyingExtension' => [['0728']],
		'PHPStan\Type\Symfony\InputBagDynamicReturnTypeExtension' => [['0729']],
		'PHPStan\Type\Symfony\HeaderBagDynamicReturnTypeExtension' => [['0730']],
		'PHPStan\Type\Symfony\SerializerDynamicReturnTypeExtension' => [['0731', '0732']],
		'PHPStan\Type\Symfony\EnvelopeReturnTypeExtension' => [['0733']],
		'PHPStan\Type\ExpressionTypeResolverExtension' => [['0734']],
		'PHPStan\Type\Symfony\MessengerHandleTraitReturnTypeExtension' => [['0734']],
		'PHPStan\Type\Symfony\InputInterfaceGetArgumentDynamicReturnTypeExtension' => [['0735']],
		'PHPStan\Type\Symfony\ArgumentTypeSpecifyingExtension' => [['0736']],
		'PHPStan\Type\Symfony\InputInterfaceHasArgumentDynamicReturnTypeExtension' => [['0737']],
		'PHPStan\Type\Symfony\GetOptionTypeHelper' => [['0738']],
		'PHPStan\Type\Symfony\InputInterfaceGetOptionDynamicReturnTypeExtension' => [['0739']],
		'PHPStan\Type\Symfony\InputInterfaceGetOptionsDynamicReturnTypeExtension' => [['0740']],
		'PHPStan\Type\Symfony\OptionTypeSpecifyingExtension' => [['0741']],
		'PHPStan\Type\Symfony\InputInterfaceHasOptionDynamicReturnTypeExtension' => [['0742']],
		'PHPStan\Type\Symfony\Config\ArrayNodeDefinitionPrototypeDynamicReturnTypeExtension' => [['0743']],
		'PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension' => [['0744', '0746', '0748']],
		'PHPStan\Type\Symfony\Config\PassParentObjectDynamicReturnTypeExtension' => [['0745', '0747']],
		'PHPStan\Type\Symfony\Config\TreeBuilderDynamicReturnTypeExtension' => [['0749']],
		'PHPStan\Type\Symfony\Config\TreeBuilderGetRootNodeDynamicReturnTypeExtension' => [['0750']],
		'PHPStan\Type\Symfony\KernelInterfaceDynamicReturnTypeExtension' => [['0751']],
		'PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension' => [['0752', '0753', '0754', '0755']],
		'PHPStan\Symfony\InputBagStubFilesExtension' => [['0756']],
		'PHPStan\Symfony\SymfonyDiagnoseExtension' => [['0757']],
		'PHPStan\Type\Symfony\Form\FormInterfaceDynamicReturnTypeExtension' => [['0758']],
		'PHPStan\Type\Symfony\CommandGetHelperDynamicReturnTypeExtension' => [['0759']],
		'PHPStan\Type\Symfony\ResponseHeaderBagDynamicReturnTypeExtension' => [['0760']],
		'PHPStan\Type\Symfony\InputBagTypeSpecifyingExtension' => [['0761']],
		'PHPStan\Rules\Properties\ReadWritePropertiesExtension' => [['0762']],
		'PHPStan\Reflection\AdditionalConstructorsExtension' => [['0762']],
		'PHPStan\Symfony\RequiredAutowiringExtension' => [['0762']],
		'PHPStan\Type\Symfony\CacheInterfaceGetDynamicReturnTypeExtension' => [['0763']],
		'PHPStan\Type\Symfony\ExtensionGetConfigurationReturnTypeExtension' => [['0764']],
		'PHPStan\Analyser\ResultCache\ResultCacheMetaExtension' => [['0765']],
		'PHPStan\Symfony\SymfonyContainerResultCacheMetaExtension' => [['0765']],
	];


	public function __construct(array $params = [])
	{
		parent::__construct($params);
	}


	public function createService01(): PHPStan\Command\ErrorFormatter\CiDetectedErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\CiDetectedErrorFormatter(
			$this->getService('errorFormatter.github'),
			$this->getService('errorFormatter.teamcity')
		);
	}


	public function createService02(): PHPStan\Command\AnalyseApplication
	{
		return new PHPStan\Command\AnalyseApplication(
			$this->getService('04'),
			$this->getService('0229'),
			$this->getService('0245'),
			$this->getService('0361'),
			$this->getService('0235'),
			$this->getService('0243')
		);
	}


	public function createService03(): PHPStan\Command\FixerApplication
	{
		return new PHPStan\Command\FixerApplication(
			$this->getService('0212'),
			$this->getService('0235'),
			$this->getService('0243'),
			$this->getParameter('analysedPaths'),
			'/app',
			($this->getParameter('sysGetTempDir')) . '/phpstan-fixer',
			['1.1.1.2'],
			['/app'],
			[
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/parametersSchema.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level6.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level5.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level4.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level3.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level2.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level1.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level0.neon',
				'/app/phpstan.neon.dist',
				'/app/vendor/phpstan/phpstan-symfony/extension.neon',
				'/app/vendor/phpstan/phpstan-symfony/rules.neon',
			],
			null,
			[
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionUnionType.php',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionAttribute.php',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/Attribute85.php',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionIntersectionType.php',
			],
			null,
			'6'
		);
	}


	public function createService04(): PHPStan\Command\AnalyserRunner
	{
		return new PHPStan\Command\AnalyserRunner(
			$this->getService('0205'),
			$this->getService('0233'),
			$this->getService('0206'),
			$this->getService('0213')
		);
	}


	public function createService05(): PHPStan\Type\LazyTypeAliasResolverProvider
	{
		return new PHPStan\Type\LazyTypeAliasResolverProvider($this->getService('0223'));
	}


	public function createService06(): PHPStan\Type\PHPStan\ClassNameUsageLocationCreateIdentifierDynamicReturnTypeExtension
	{
		return new PHPStan\Type\PHPStan\ClassNameUsageLocationCreateIdentifierDynamicReturnTypeExtension;
	}


	public function createService07(): PHPStan\Type\UsefulTypeAliasResolver
	{
		return new PHPStan\Type\UsefulTypeAliasResolver(
			[],
			$this->getService('0254'),
			$this->getService('0251'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService08(): PHPStan\Type\ClosureTypeFactory
	{
		return new PHPStan\Type\ClosureTypeFactory(
			$this->getService('0183'),
			$this->getService('0676'),
			$this->getService('betterReflectionReflector'),
			$this->getService('0204'),
			$this->getService('currentPhpVersionPhpParser')
		);
	}


	public function createService09(): PHPStan\Type\FileTypeMapper
	{
		return new PHPStan\Type\FileTypeMapper(
			$this->getService('0204'),
			$this->getService('defaultAnalysisParser'),
			$this->getService('0255'),
			$this->getService('0253'),
			$this->getService('0225'),
			$this->getService('0211')
		);
	}


	public function createService010(): PHPStan\Type\Php\PregFilterFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\PregFilterFunctionReturnTypeExtension;
	}


	public function createService011(): PHPStan\Type\Php\ArrayKeyExistsFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\ArrayKeyExistsFunctionTypeSpecifyingExtension;
	}


	public function createService012(): PHPStan\Type\Php\GetDebugTypeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\GetDebugTypeFunctionReturnTypeExtension;
	}


	public function createService013(): PHPStan\Type\Php\MbConvertEncodingFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\MbConvertEncodingFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService014(): PHPStan\Type\Php\IdateFunctionReturnTypeHelper
	{
		return new PHPStan\Type\Php\IdateFunctionReturnTypeHelper;
	}


	public function createService015(): PHPStan\Type\Php\StrContainingTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\StrContainingTypeSpecifyingExtension;
	}


	public function createService016(): PHPStan\Type\Php\IsAFunctionTypeSpecifyingHelper
	{
		return new PHPStan\Type\Php\IsAFunctionTypeSpecifyingHelper;
	}


	public function createService017(): PHPStan\Type\Php\ArrayFindFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayFindFunctionReturnTypeExtension($this->getService('0113'));
	}


	public function createService018(): PHPStan\Type\Php\BcMathStringOrNullReturnTypeExtension
	{
		return new PHPStan\Type\Php\BcMathStringOrNullReturnTypeExtension($this->getService('0282'));
	}


	public function createService019(): PHPStan\Type\Php\DefineConstantTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\DefineConstantTypeSpecifyingExtension;
	}


	public function createService020(): PHPStan\Type\Php\GettimeofdayDynamicFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\GettimeofdayDynamicFunctionReturnTypeExtension;
	}


	public function createService021(): PHPStan\Type\Php\ArrayMergeFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayMergeFunctionDynamicReturnTypeExtension;
	}


	public function createService022(): PHPStan\Type\Php\ArrayColumnFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayColumnFunctionReturnTypeExtension($this->getService('0140'));
	}


	public function createService023(): PHPStan\Type\Php\GetCalledClassDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\GetCalledClassDynamicReturnTypeExtension;
	}


	public function createService024(): PHPStan\Type\Php\DateTimeSubMethodThrowTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeSubMethodThrowTypeExtension($this->getService('0282'));
	}


	public function createService025(): PHPStan\Type\Php\DateIntervalDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateIntervalDynamicReturnTypeExtension;
	}


	public function createService026(): PHPStan\Type\Php\AssertFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\AssertFunctionTypeSpecifyingExtension;
	}


	public function createService027(): PHPStan\Type\Php\DsMapDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\DsMapDynamicReturnTypeExtension;
	}


	public function createService028(): PHPStan\Type\Php\ClosureBindToDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ClosureBindToDynamicReturnTypeExtension;
	}


	public function createService029(): PHPStan\Type\Php\GetClassDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\GetClassDynamicReturnTypeExtension;
	}


	public function createService030(): PHPStan\Type\Php\ArrayFillFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayFillFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService031(): PHPStan\Type\Php\MbStrlenFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\MbStrlenFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService032(): PHPStan\Type\Php\RegexArrayShapeMatcher
	{
		return new PHPStan\Type\Php\RegexArrayShapeMatcher(
			$this->getService('0179'),
			$this->getService('0180'),
			$this->getService('0282')
		);
	}


	public function createService033(): PHPStan\Type\Php\DefinedConstantTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\DefinedConstantTypeSpecifyingExtension($this->getService('092'));
	}


	public function createService034(): PHPStan\Type\Php\Base64DecodeDynamicFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\Base64DecodeDynamicFunctionReturnTypeExtension;
	}


	public function createService035(): PHPStan\Type\Php\OpenSslEncryptParameterOutTypeExtension
	{
		return new PHPStan\Type\Php\OpenSslEncryptParameterOutTypeExtension;
	}


	public function createService036(): PHPStan\Type\Php\HashFunctionsReturnTypeExtension
	{
		return new PHPStan\Type\Php\HashFunctionsReturnTypeExtension($this->getService('0282'));
	}


	public function createService037(): PHPStan\Type\Php\ArrayNextDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayNextDynamicReturnTypeExtension;
	}


	public function createService038(): PHPStan\Type\Php\MbFunctionsReturnTypeExtension
	{
		return new PHPStan\Type\Php\MbFunctionsReturnTypeExtension($this->getService('0282'));
	}


	public function createService039(): PHPStan\Type\Php\PDOConnectReturnTypeExtension
	{
		return new PHPStan\Type\Php\PDOConnectReturnTypeExtension($this->getService('0282'));
	}


	public function createService040(): PHPStan\Type\Php\ArraySliceFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArraySliceFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService041(): PHPStan\Type\Php\ReflectionFunctionConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionFunctionConstructorThrowTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService042(): PHPStan\Type\Php\SscanfFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\SscanfFunctionDynamicReturnTypeExtension;
	}


	public function createService043(): PHPStan\Type\Php\ArrayValuesFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayValuesFunctionDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService044(): PHPStan\Type\Php\DateTimeDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeDynamicReturnTypeExtension;
	}


	public function createService045(): PHPStan\Type\Php\ArrayKeyLastDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayKeyLastDynamicReturnTypeExtension;
	}


	public function createService046(): PHPStan\Type\Php\IteratorToArrayFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\IteratorToArrayFunctionReturnTypeExtension;
	}


	public function createService047(): PHPStan\Type\Php\GettypeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\GettypeFunctionReturnTypeExtension;
	}


	public function createService048(): PHPStan\Type\Php\SetTypeFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\SetTypeFunctionTypeSpecifyingExtension;
	}


	public function createService049(): PHPStan\Type\Php\NumberFormatFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\NumberFormatFunctionDynamicReturnTypeExtension;
	}


	public function createService050(): PHPStan\Type\Php\ArrayShiftFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayShiftFunctionReturnTypeExtension;
	}


	public function createService051(): PHPStan\Type\Php\ClosureFromCallableDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ClosureFromCallableDynamicReturnTypeExtension;
	}


	public function createService052(): PHPStan\Type\Php\IsAFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\IsAFunctionTypeSpecifyingExtension($this->getService('016'));
	}


	public function createService053(): PHPStan\Type\Php\RandomIntFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\RandomIntFunctionReturnTypeExtension;
	}


	public function createService054(): PHPStan\Type\Php\VersionCompareFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\VersionCompareFunctionDynamicReturnTypeExtension(
			null,
			$this->getService('0279'),
			$this->getService('0282')
		);
	}


	public function createService055(): PHPStan\Type\Php\StrtotimeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrtotimeFunctionReturnTypeExtension;
	}


	public function createService056(): PHPStan\Type\Php\CtypeDigitFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\CtypeDigitFunctionTypeSpecifyingExtension;
	}


	public function createService057(): PHPStan\Type\Php\MinMaxFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\MinMaxFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService058(): PHPStan\Type\Php\ArrayChunkFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayChunkFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService059(): PHPStan\Type\Php\LtrimFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\LtrimFunctionReturnTypeExtension;
	}


	public function createService060(): PHPStan\Type\Php\SubstrDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\SubstrDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService061(): PHPStan\Type\Php\BcMathNumberOperatorTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\BcMathNumberOperatorTypeSpecifyingExtension($this->getService('0282'));
	}


	public function createService062(): PHPStan\Type\Php\ReplaceFunctionsDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ReplaceFunctionsDynamicReturnTypeExtension;
	}


	public function createService063(): PHPStan\Type\Php\ArrayKeyDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayKeyDynamicReturnTypeExtension;
	}


	public function createService064(): PHPStan\Type\Php\SimpleXMLElementClassPropertyReflectionExtension
	{
		return new PHPStan\Type\Php\SimpleXMLElementClassPropertyReflectionExtension;
	}


	public function createService065(): PHPStan\Type\Php\MethodExistsTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\MethodExistsTypeSpecifyingExtension;
	}


	public function createService066(): PHPStan\Type\Php\IniGetReturnTypeExtension
	{
		return new PHPStan\Type\Php\IniGetReturnTypeExtension;
	}


	public function createService067(): PHPStan\Type\Php\DateIntervalConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\DateIntervalConstructorThrowTypeExtension($this->getService('0282'));
	}


	public function createService068(): PHPStan\Type\Php\StrRepeatFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrRepeatFunctionReturnTypeExtension;
	}


	public function createService069(): PHPStan\Type\Php\NonEmptyStringFunctionsReturnTypeExtension
	{
		return new PHPStan\Type\Php\NonEmptyStringFunctionsReturnTypeExtension;
	}


	public function createService070(): PHPStan\Type\Php\ArrayFindKeyFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayFindKeyFunctionReturnTypeExtension;
	}


	public function createService071(): PHPStan\Type\Php\ArrayReduceFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayReduceFunctionReturnTypeExtension;
	}


	public function createService072(): PHPStan\Type\Php\DateTimeModifyMethodThrowTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeModifyMethodThrowTypeExtension($this->getService('0282'));
	}


	public function createService073(): PHPStan\Type\Php\StrCaseFunctionsReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrCaseFunctionsReturnTypeExtension;
	}


	public function createService074(): PHPStan\Type\Php\FilterInputDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\FilterInputDynamicReturnTypeExtension($this->getService('0153'));
	}


	public function createService075(): PHPStan\Type\Php\ArrayFilterFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayFilterFunctionReturnTypeExtension($this->getService('0113'));
	}


	public function createService076(): PHPStan\Type\Php\TypeSpecifyingFunctionsDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\TypeSpecifyingFunctionsDynamicReturnTypeExtension(
			$this->getService('reflectionProvider'),
			false,
			['stdClass']
		);
	}


	public function createService077(): PHPStan\Type\Php\SimpleXMLElementConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\SimpleXMLElementConstructorThrowTypeExtension;
	}


	public function createService078(): PHPStan\Type\Php\DateTimeCreateDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeCreateDynamicReturnTypeExtension;
	}


	public function createService079(): PHPStan\Type\Php\PowFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\PowFunctionReturnTypeExtension;
	}


	public function createService080(): PHPStan\Type\Php\SimpleXMLElementXpathMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\SimpleXMLElementXpathMethodReturnTypeExtension;
	}


	public function createService081(): PHPStan\Type\Php\ArraySpliceFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArraySpliceFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService082(): PHPStan\Type\Php\StrrevFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrrevFunctionReturnTypeExtension;
	}


	public function createService083(): PHPStan\Type\Php\OpensslCipherFunctionsReturnTypeExtension
	{
		return new PHPStan\Type\Php\OpensslCipherFunctionsReturnTypeExtension($this->getService('0282'));
	}


	public function createService084(): PHPStan\Type\Php\DateFormatFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateFormatFunctionReturnTypeExtension($this->getService('087'));
	}


	public function createService085(): PHPStan\Type\Php\ClassExistsFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\ClassExistsFunctionTypeSpecifyingExtension;
	}


	public function createService086(): PHPStan\Type\Php\ArrayCombineFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayCombineFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService087(): PHPStan\Type\Php\DateFunctionReturnTypeHelper
	{
		return new PHPStan\Type\Php\DateFunctionReturnTypeHelper;
	}


	public function createService088(): PHPStan\Type\Php\IsCallableFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\IsCallableFunctionTypeSpecifyingExtension($this->getService('065'));
	}


	public function createService089(): PHPStan\Type\Php\CountCharsFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\CountCharsFunctionDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService090(): PHPStan\Type\Php\ParseStrParameterOutTypeExtension
	{
		return new PHPStan\Type\Php\ParseStrParameterOutTypeExtension;
	}


	public function createService091(): PHPStan\Type\Php\XMLReaderOpenReturnTypeExtension
	{
		return new PHPStan\Type\Php\XMLReaderOpenReturnTypeExtension;
	}


	public function createService092(): PHPStan\Type\Php\ConstantHelper
	{
		return new PHPStan\Type\Php\ConstantHelper;
	}


	public function createService093(): PHPStan\Type\Php\RoundFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\RoundFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService094(): PHPStan\Type\Php\ArrayRandFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayRandFunctionReturnTypeExtension;
	}


	public function createService095(): PHPStan\Type\Php\DateTimeZoneConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeZoneConstructorThrowTypeExtension($this->getService('0282'));
	}


	public function createService096(): PHPStan\Type\Php\ReflectionClassConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionClassConstructorThrowTypeExtension;
	}


	public function createService097(): PHPStan\Type\Php\TrimFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\TrimFunctionDynamicReturnTypeExtension;
	}


	public function createService098(): PHPStan\Type\Php\PregMatchParameterOutTypeExtension
	{
		return new PHPStan\Type\Php\PregMatchParameterOutTypeExtension($this->getService('032'));
	}


	public function createService099(): PHPStan\Type\Php\JsonThrowTypeExtension
	{
		return new PHPStan\Type\Php\JsonThrowTypeExtension($this->getService('reflectionProvider'), $this->getService('0177'));
	}


	public function createService0100(): PHPStan\Type\Php\SimpleXMLElementAsXMLMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\SimpleXMLElementAsXMLMethodReturnTypeExtension;
	}


	public function createService0101(): PHPStan\Type\Php\ArraySearchFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArraySearchFunctionDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0102(): PHPStan\Type\Php\InArrayFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\InArrayFunctionTypeSpecifyingExtension;
	}


	public function createService0103(): PHPStan\Type\Php\MbSubstituteCharacterDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\MbSubstituteCharacterDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0104(): PHPStan\Type\Php\AbsFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\AbsFunctionDynamicReturnTypeExtension;
	}


	public function createService0105(): PHPStan\Type\Php\ArrayFillKeysFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayFillKeysFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService0106(): PHPStan\Type\Php\ReflectionClassIsSubclassOfTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\ReflectionClassIsSubclassOfTypeSpecifyingExtension;
	}


	public function createService0107(): PHPStan\Type\Php\ClosureBindDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ClosureBindDynamicReturnTypeExtension;
	}


	public function createService0108(): PHPStan\Type\Php\StrPadFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrPadFunctionReturnTypeExtension;
	}


	public function createService0109(): PHPStan\Type\Php\StrWordCountFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrWordCountFunctionDynamicReturnTypeExtension;
	}


	public function createService0110(): PHPStan\Type\Php\PregMatchTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\PregMatchTypeSpecifyingExtension($this->getService('032'));
	}


	public function createService0111(): PHPStan\Type\Php\CountFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\CountFunctionReturnTypeExtension;
	}


	public function createService0112(): PHPStan\Type\Php\ArrayIntersectKeyFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayIntersectKeyFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService0113(): PHPStan\Type\Php\ArrayFilterFunctionReturnTypeHelper
	{
		return new PHPStan\Type\Php\ArrayFilterFunctionReturnTypeHelper(
			$this->getService('reflectionProvider'),
			$this->getService('0282')
		);
	}


	public function createService0114(): PHPStan\Type\Php\ArrayMapFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayMapFunctionReturnTypeExtension;
	}


	public function createService0115(): PHPStan\Type\Php\ArrayChangeKeyCaseFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayChangeKeyCaseFunctionReturnTypeExtension;
	}


	public function createService0116(): PHPStan\Type\Php\ArrayKeysFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayKeysFunctionDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0117(): PHPStan\Type\Php\ArrayReverseFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayReverseFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService0118(): PHPStan\Type\Php\CompactFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\CompactFunctionReturnTypeExtension(true);
	}


	public function createService0119(): PHPStan\Type\Php\ArrayFlipFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayFlipFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService0120(): PHPStan\Type\Php\AssertThrowTypeExtension
	{
		return new PHPStan\Type\Php\AssertThrowTypeExtension;
	}


	public function createService0121(): PHPStan\Type\Php\DateTimeConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeConstructorThrowTypeExtension($this->getService('0282'));
	}


	public function createService0122(): PHPStan\Type\Php\ReflectionMethodConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionMethodConstructorThrowTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService0123(): PHPStan\Type\Php\ArrayReplaceFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayReplaceFunctionReturnTypeExtension;
	}


	public function createService0124(): PHPStan\Type\Php\ReflectionPropertyConstructorThrowTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionPropertyConstructorThrowTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService0125(): PHPStan\Type\Php\StatDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\StatDynamicReturnTypeExtension;
	}


	public function createService0126(): PHPStan\Type\Php\DateFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateFunctionReturnTypeExtension($this->getService('087'));
	}


	public function createService0127(): PHPStan\Type\Php\ArrayCurrentDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayCurrentDynamicReturnTypeExtension;
	}


	public function createService0128(): PHPStan\Type\Php\GetParentClassDynamicFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\GetParentClassDynamicFunctionReturnTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService0129(): PHPStan\Type\Php\FunctionExistsFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\FunctionExistsFunctionTypeSpecifyingExtension;
	}


	public function createService0130(): PHPStan\Type\Php\CountFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\CountFunctionTypeSpecifyingExtension;
	}


	public function createService0131(): PHPStan\Type\Php\HighlightStringDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\HighlightStringDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0132(): PHPStan\Type\Php\DateFormatMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateFormatMethodReturnTypeExtension($this->getService('087'));
	}


	public function createService0133(): PHPStan\Type\Php\StrSplitFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrSplitFunctionReturnTypeExtension($this->getService('0282'));
	}


	public function createService0134(): PHPStan\Type\Php\ArgumentBasedFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArgumentBasedFunctionReturnTypeExtension;
	}


	public function createService0135(): PHPStan\Type\Php\StrTokFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrTokFunctionReturnTypeExtension;
	}


	public function createService0136(): PHPStan\Type\Php\DsMapDynamicMethodThrowTypeExtension
	{
		return new PHPStan\Type\Php\DsMapDynamicMethodThrowTypeExtension;
	}


	public function createService0137(): PHPStan\Type\Php\PropertyExistsTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\PropertyExistsTypeSpecifyingExtension($this->getService('0312'));
	}


	public function createService0138(): PHPStan\Type\Php\IntdivThrowTypeExtension
	{
		return new PHPStan\Type\Php\IntdivThrowTypeExtension;
	}


	public function createService0139(): PHPStan\Type\Php\ArrayPointerFunctionsDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayPointerFunctionsDynamicReturnTypeExtension;
	}


	public function createService0140(): PHPStan\Type\Php\ArrayColumnHelper
	{
		return new PHPStan\Type\Php\ArrayColumnHelper($this->getService('0282'));
	}


	public function createService0141(): PHPStan\Type\Php\ArrayPopFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayPopFunctionReturnTypeExtension;
	}


	public function createService0142(): PHPStan\Type\Php\ImplodeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ImplodeFunctionReturnTypeExtension;
	}


	public function createService0143(): PHPStan\Type\Php\PathinfoFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\PathinfoFunctionDynamicReturnTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService0144(): PHPStan\Type\Php\ThrowableReturnTypeExtension
	{
		return new PHPStan\Type\Php\ThrowableReturnTypeExtension;
	}


	public function createService0145(): PHPStan\Type\Php\DioStatDynamicFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\DioStatDynamicFunctionReturnTypeExtension;
	}


	public function createService0146(): PHPStan\Type\Php\CurlGetinfoFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\CurlGetinfoFunctionDynamicReturnTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService0147(): PHPStan\Type\Php\StrIncrementDecrementFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrIncrementDecrementFunctionReturnTypeExtension;
	}


	public function createService0148(): PHPStan\Type\Php\ParseUrlFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ParseUrlFunctionDynamicReturnTypeExtension;
	}


	public function createService0149(): PHPStan\Type\Php\DateIntervalFormatDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateIntervalFormatDynamicReturnTypeExtension;
	}


	public function createService0150(): PHPStan\Type\Php\IdateFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\IdateFunctionReturnTypeExtension($this->getService('014'));
	}


	public function createService0151(): PHPStan\Type\Php\ArraySearchFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\ArraySearchFunctionTypeSpecifyingExtension;
	}


	public function createService0152(): PHPStan\Type\Php\MicrotimeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\MicrotimeFunctionReturnTypeExtension;
	}


	public function createService0153(): PHPStan\Type\Php\FilterFunctionReturnTypeHelper
	{
		return new PHPStan\Type\Php\FilterFunctionReturnTypeHelper($this->getService('reflectionProvider'), $this->getService('0282'));
	}


	public function createService0154(): PHPStan\Type\Php\ClassImplementsFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ClassImplementsFunctionReturnTypeExtension;
	}


	public function createService0155(): PHPStan\Type\Php\HrtimeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\HrtimeFunctionReturnTypeExtension;
	}


	public function createService0156(): PHPStan\Type\Php\DatePeriodConstructorReturnTypeExtension
	{
		return new PHPStan\Type\Php\DatePeriodConstructorReturnTypeExtension;
	}


	public function createService0157(): PHPStan\Type\Php\SprintfFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\SprintfFunctionDynamicReturnTypeExtension;
	}


	public function createService0158(): PHPStan\Type\Php\IsSubclassOfFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\IsSubclassOfFunctionTypeSpecifyingExtension($this->getService('016'));
	}


	public function createService0159(): PHPStan\Type\Php\FilterVarArrayDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\FilterVarArrayDynamicReturnTypeExtension(
			$this->getService('0153'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0160(): PHPStan\Type\Php\TriggerErrorDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\TriggerErrorDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0161(): PHPStan\Type\Php\PregSplitDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\PregSplitDynamicReturnTypeExtension($this->getService('0177'));
	}


	public function createService0162(): PHPStan\Type\Php\BackedEnumFromMethodDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\BackedEnumFromMethodDynamicReturnTypeExtension;
	}


	public function createService0163(): PHPStan\Type\Php\FilterVarDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\FilterVarDynamicReturnTypeExtension($this->getService('0153'));
	}


	public function createService0164(): PHPStan\Type\Php\ExplodeFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ExplodeFunctionDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0165(): PHPStan\Type\Php\StrlenFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrlenFunctionReturnTypeExtension;
	}


	public function createService0166(): PHPStan\Type\Php\ArrayPadDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayPadDynamicReturnTypeExtension;
	}


	public function createService0167(): PHPStan\Type\Php\GetDefinedVarsFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\GetDefinedVarsFunctionReturnTypeExtension;
	}


	public function createService0168(): PHPStan\Type\Php\ArrayKeyFirstDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArrayKeyFirstDynamicReturnTypeExtension;
	}


	public function createService0169(): PHPStan\Type\Php\JsonThrowOnErrorDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\JsonThrowOnErrorDynamicReturnTypeExtension(
			$this->getService('reflectionProvider'),
			$this->getService('0177')
		);
	}


	public function createService0170(): PHPStan\Type\Php\ConstantFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\ConstantFunctionReturnTypeExtension($this->getService('092'));
	}


	public function createService0171(): PHPStan\Type\Php\IsIterableFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\IsIterableFunctionTypeSpecifyingExtension;
	}


	public function createService0172(): PHPStan\Type\Php\RangeFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\RangeFunctionReturnTypeExtension;
	}


	public function createService0173(): PHPStan\Type\Php\IsArrayFunctionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Php\IsArrayFunctionTypeSpecifyingExtension;
	}


	public function createService0174(): PHPStan\Type\Php\ArraySumFunctionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Php\ArraySumFunctionDynamicReturnTypeExtension;
	}


	public function createService0175(): PHPStan\Type\Php\PregReplaceCallbackClosureTypeExtension
	{
		return new PHPStan\Type\Php\PregReplaceCallbackClosureTypeExtension($this->getService('032'));
	}


	public function createService0176(): PHPStan\Type\Php\StrvalFamilyFunctionReturnTypeExtension
	{
		return new PHPStan\Type\Php\StrvalFamilyFunctionReturnTypeExtension;
	}


	public function createService0177(): PHPStan\Type\BitwiseFlagHelper
	{
		return new PHPStan\Type\BitwiseFlagHelper($this->getService('reflectionProvider'));
	}


	public function createService0178(): PHPStan\Type\Constant\OversizedArrayBuilder
	{
		return new PHPStan\Type\Constant\OversizedArrayBuilder;
	}


	public function createService0179(): PHPStan\Type\Regex\RegexGroupParser
	{
		return new PHPStan\Type\Regex\RegexGroupParser($this->getService('0282'), $this->getService('0180'));
	}


	public function createService0180(): PHPStan\Type\Regex\RegexExpressionHelper
	{
		return new PHPStan\Type\Regex\RegexExpressionHelper($this->getService('0183'));
	}


	public function createService0181(): PHPStan\Fixable\Patcher
	{
		return new PHPStan\Fixable\Patcher;
	}


	public function createService0182(): PHPStan\Fixable\PhpDoc\PhpDocEditor
	{
		return new PHPStan\Fixable\PhpDoc\PhpDocEditor($this->getService('0674'), $this->getService('0670'), $this->getService('0673'));
	}


	public function createService0183(): PHPStan\Reflection\InitializerExprTypeResolver
	{
		return new PHPStan\Reflection\InitializerExprTypeResolver(
			$this->getService('0228'),
			$this->getService('0204'),
			$this->getService('0282'),
			$this->getService('0218'),
			$this->getService('0178'),
			false
		);
	}


	public function createService0184(): PHPStan\Reflection\ConstructorsHelper
	{
		return new PHPStan\Reflection\ConstructorsHelper($this->getService('0223'), []);
	}


	public function createService0185(): PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumDynamicReturnTypeExtension
	{
		return new PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumDynamicReturnTypeExtension($this->getService('0282'));
	}


	public function createService0186(): PHPStan\Reflection\BetterReflection\SourceStubber\ReflectionSourceStubberFactory
	{
		return new PHPStan\Reflection\BetterReflection\SourceStubber\ReflectionSourceStubberFactory(
			$this->getService('0226'),
			$this->getService('0282')
		);
	}


	public function createService0187(): PHPStan\Reflection\BetterReflection\SourceStubber\PhpStormStubsSourceStubberFactory
	{
		return new PHPStan\Reflection\BetterReflection\SourceStubber\PhpStormStubsSourceStubberFactory(
			$this->getService('php8PhpParser'),
			$this->getService('0226'),
			$this->getService('0282')
		);
	}


	public function createService0188(): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocatorRepository
	{
		return new PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocatorRepository($this->getService('0357'));
	}


	public function createService0189(): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedDirectorySourceLocatorRepository
	{
		return new PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedDirectorySourceLocatorRepository($this->getService('0190'));
	}


	public function createService0190(): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedDirectorySourceLocatorFactory
	{
		return new PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedDirectorySourceLocatorFactory(
			$this->getService('0191'),
			$this->getService('fileFinderScan'),
			$this->getService('0282'),
			$this->getService('0283')
		);
	}


	public function createService0191(): PHPStan\Reflection\BetterReflection\SourceLocator\FileNodesFetcher
	{
		return new PHPStan\Reflection\BetterReflection\SourceLocator\FileNodesFetcher(
			$this->getService('0678'),
			$this->getService('defaultAnalysisParser')
		);
	}


	public function createService0192(): PHPStan\Reflection\BetterReflection\SourceLocator\ComposerJsonAndInstalledJsonSourceLocatorMaker
	{
		return new PHPStan\Reflection\BetterReflection\SourceLocator\ComposerJsonAndInstalledJsonSourceLocatorMaker(
			$this->getService('0189'),
			$this->getService('0356'),
			$this->getService('0190'),
			$this->getService('0282')
		);
	}


	public function createService0193(): PHPStan\Reflection\BetterReflection\BetterReflectionSourceLocatorFactory
	{
		return new PHPStan\Reflection\BetterReflection\BetterReflectionSourceLocatorFactory(
			$this->getService('phpParserDecorator'),
			$this->getService('php8PhpParser'),
			$this->getService('0675'),
			$this->getService('0676'),
			$this->getService('0188'),
			$this->getService('0189'),
			$this->getService('0192'),
			$this->getService('0356'),
			$this->getService('0191'),
			[],
			[],
			$this->getParameter('analysedPaths'),
			['/app'],
			$this->getParameter('analysedPathsFromConfig'),
			false,
			$this->getParameter('singleReflectionFile')
		);
	}


	public function createService0194(): PHPStan\Reflection\Deprecation\DeprecationProvider
	{
		return new PHPStan\Reflection\Deprecation\DeprecationProvider($this->getService('0223'));
	}


	public function createService0195(): PHPStan\Reflection\SignatureMap\NativeFunctionReflectionProvider
	{
		return new PHPStan\Reflection\SignatureMap\NativeFunctionReflectionProvider(
			$this->getService('0199'),
			$this->getService('betterReflectionReflector'),
			$this->getService('09'),
			$this->getService('stubPhpDocProvider'),
			$this->getService('0203')
		);
	}


	public function createService0196(): PHPStan\Reflection\SignatureMap\SignatureMapParser
	{
		return new PHPStan\Reflection\SignatureMap\SignatureMapParser($this->getService('0254'));
	}


	public function createService0197(): PHPStan\Reflection\SignatureMap\FunctionSignatureMapProvider
	{
		return new PHPStan\Reflection\SignatureMap\FunctionSignatureMapProvider(
			$this->getService('0196'),
			$this->getService('0183'),
			$this->getService('0282'),
			false
		);
	}


	public function createService0198(): PHPStan\Reflection\SignatureMap\SignatureMapProviderFactory
	{
		return new PHPStan\Reflection\SignatureMap\SignatureMapProviderFactory(
			$this->getService('0282'),
			$this->getService('0197'),
			$this->getService('0200')
		);
	}


	public function createService0199(): PHPStan\Reflection\SignatureMap\SignatureMapProvider
	{
		return $this->getService('0198')->create();
	}


	public function createService0200(): PHPStan\Reflection\SignatureMap\Php8SignatureMapProvider
	{
		return new PHPStan\Reflection\SignatureMap\Php8SignatureMapProvider(
			$this->getService('0197'),
			$this->getService('0191'),
			$this->getService('09'),
			$this->getService('0282'),
			$this->getService('0183'),
			$this->getService('0204')
		);
	}


	public function createService0201(): PHPStan\Reflection\Php\SealedAllowedSubTypesClassReflectionExtension
	{
		return new PHPStan\Reflection\Php\SealedAllowedSubTypesClassReflectionExtension;
	}


	public function createService0202(): PHPStan\Reflection\Php\EnumAllowedSubTypesClassReflectionExtension
	{
		return new PHPStan\Reflection\Php\EnumAllowedSubTypesClassReflectionExtension;
	}


	public function createService0203(): PHPStan\Reflection\AttributeReflectionFactory
	{
		return new PHPStan\Reflection\AttributeReflectionFactory($this->getService('0183'), $this->getService('0204'));
	}


	public function createService0204(): PHPStan\Reflection\ReflectionProvider\LazyReflectionProviderProvider
	{
		return new PHPStan\Reflection\ReflectionProvider\LazyReflectionProviderProvider($this->getService('0223'));
	}


	public function createService0205(): PHPStan\Parallel\Scheduler
	{
		return new PHPStan\Parallel\Scheduler(20, 32, 2);
	}


	public function createService0206(): PHPStan\Parallel\ParallelAnalyser
	{
		return new PHPStan\Parallel\ParallelAnalyser(50, 600.0, 134217728);
	}


	public function createService0207(): PHPStan\Dependency\DependencyResolver
	{
		return new PHPStan\Dependency\DependencyResolver(
			$this->getService('0211'),
			$this->getService('reflectionProvider'),
			$this->getService('0208'),
			$this->getService('09')
		);
	}


	public function createService0208(): PHPStan\Dependency\ExportedNodeResolver
	{
		return new PHPStan\Dependency\ExportedNodeResolver(
			$this->getService('reflectionProvider'),
			$this->getService('09'),
			$this->getService('0227')
		);
	}


	public function createService0209(): PHPStan\Dependency\ExportedNodeFetcher
	{
		return new PHPStan\Dependency\ExportedNodeFetcher($this->getService('defaultAnalysisParser'), $this->getService('0677'));
	}


	public function createService0210(): PHPStan\File\FileExcluderFactory
	{
		return new PHPStan\File\FileExcluderFactory(
			$this->getService('0360'),
			['analyseAndScan' => ['/app/vendor', '/app/var'], 'analyse' => []]
		);
	}


	public function createService0211(): PHPStan\File\FileHelper
	{
		return new PHPStan\File\FileHelper('/app');
	}


	public function createService0212(): PHPStan\File\FileMonitor
	{
		return new PHPStan\File\FileMonitor(
			$this->getService('fileFinderAnalyse'),
			$this->getService('fileFinderScan'),
			$this->getParameter('analysedPaths'),
			$this->getParameter('analysedPathsFromConfig'),
			[],
			[]
		);
	}


	public function createService0213(): PHPStan\Process\CpuCoreCounter
	{
		return new PHPStan\Process\CpuCoreCounter;
	}


	public function createService0214(): PHPStan\DependencyInjection\Type\LazyParameterClosureTypeExtensionProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyParameterClosureTypeExtensionProvider($this->getService('0223'));
	}


	public function createService0215(): PHPStan\DependencyInjection\Type\LazyDynamicReturnTypeExtensionRegistryProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyDynamicReturnTypeExtensionRegistryProvider($this->getService('0223'));
	}


	public function createService0216(): PHPStan\DependencyInjection\Type\LazyParameterOutTypeExtensionProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyParameterOutTypeExtensionProvider($this->getService('0223'));
	}


	public function createService0217(): PHPStan\DependencyInjection\Type\LazyDynamicThrowTypeExtensionProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyDynamicThrowTypeExtensionProvider($this->getService('0223'));
	}


	public function createService0218(): PHPStan\DependencyInjection\Type\LazyOperatorTypeSpecifyingExtensionRegistryProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyOperatorTypeSpecifyingExtensionRegistryProvider($this->getService('0223'));
	}


	public function createService0219(): PHPStan\DependencyInjection\Type\LazyExpressionTypeResolverExtensionRegistryProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyExpressionTypeResolverExtensionRegistryProvider($this->getService('0223'));
	}


	public function createService0220(): PHPStan\DependencyInjection\Type\LazyParameterClosureThisExtensionProvider
	{
		return new PHPStan\DependencyInjection\Type\LazyParameterClosureThisExtensionProvider($this->getService('0223'));
	}


	public function createService0221(): PHPStan\DependencyInjection\DerivativeContainerFactory
	{
		return new PHPStan\DependencyInjection\DerivativeContainerFactory(
			'/app',
			'/app/var/.phpstan-cache',
			['phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level6.neon', '/app/phpstan.neon.dist'],
			$this->getParameter('analysedPaths'),
			['/app'],
			$this->getParameter('analysedPathsFromConfig'),
			'6',
			null,
			null,
			$this->getParameter('singleReflectionFile'),
			$this->getParameter('singleReflectionInsteadOfFile')
		);
	}


	public function createService0222(): PHPStan\DependencyInjection\Reflection\LazyClassReflectionExtensionRegistryProvider
	{
		return new PHPStan\DependencyInjection\Reflection\LazyClassReflectionExtensionRegistryProvider($this->getService('0223'));
	}


	public function createService0223(): PHPStan\DependencyInjection\MemoizingContainer
	{
		return new PHPStan\DependencyInjection\MemoizingContainer($this->getService('0224'));
	}


	public function createService0224(): PHPStan\DependencyInjection\Nette\NetteContainer
	{
		return new PHPStan\DependencyInjection\Nette\NetteContainer($this);
	}


	public function createService0225(): PHPStan\Broker\AnonymousClassNameHelper
	{
		return new PHPStan\Broker\AnonymousClassNameHelper($this->getService('0211'), $this->getService('simpleRelativePathHelper'));
	}


	public function createService0226(): PHPStan\Node\Printer\Printer
	{
		return new PHPStan\Node\Printer\Printer;
	}


	public function createService0227(): PHPStan\Node\Printer\ExprPrinter
	{
		return new PHPStan\Node\Printer\ExprPrinter($this->getService('0226'));
	}


	public function createService0228(): PHPStan\Analyser\ConstantResolver
	{
		return $this->getService('0237')->create();
	}


	public function createService0229(): PHPStan\Analyser\AnalyserResultFinalizer
	{
		return new PHPStan\Analyser\AnalyserResultFinalizer(
			$this->getService('registry'),
			$this->getService('0236'),
			$this->getService('0230'),
			$this->getService('0240'),
			$this->getService('0232'),
			true
		);
	}


	public function createService0230(): PHPStan\Analyser\RuleErrorTransformer
	{
		return new PHPStan\Analyser\RuleErrorTransformer($this->getService('currentPhpVersionPhpParser'));
	}


	public function createService0231(): PHPStan\Analyser\ResultCache\ResultCacheClearer
	{
		return new PHPStan\Analyser\ResultCache\ResultCacheClearer('/app/var/.phpstan-cache/resultCache.php');
	}


	public function createService0232(): PHPStan\Analyser\LocalIgnoresProcessor
	{
		return new PHPStan\Analyser\LocalIgnoresProcessor;
	}


	public function createService0233(): PHPStan\Analyser\Analyser
	{
		return new PHPStan\Analyser\Analyser(
			$this->getService('0241'),
			$this->getService('registry'),
			$this->getService('0355'),
			$this->getService('0238'),
			50
		);
	}


	public function createService0234(): PHPStan\Analyser\Ignore\IgnoreLexer
	{
		return new PHPStan\Analyser\Ignore\IgnoreLexer;
	}


	public function createService0235(): PHPStan\Analyser\Ignore\IgnoredErrorHelper
	{
		return new PHPStan\Analyser\Ignore\IgnoredErrorHelper($this->getService('0211'), [], true);
	}


	public function createService0236(): PHPStan\Analyser\IgnoreErrorExtensionProvider
	{
		return new PHPStan\Analyser\IgnoreErrorExtensionProvider($this->getService('0223'));
	}


	public function createService0237(): PHPStan\Analyser\ConstantResolverFactory
	{
		return new PHPStan\Analyser\ConstantResolverFactory($this->getService('0204'), $this->getService('0223'));
	}


	public function createService0238(): PHPStan\Analyser\NodeScopeResolver
	{
		return new PHPStan\Analyser\NodeScopeResolver(
			$this->getService('reflectionProvider'),
			$this->getService('0183'),
			$this->getService('nodeScopeResolverReflector'),
			$this->getService('0222'),
			$this->getService('0216'),
			$this->getService('defaultAnalysisParser'),
			$this->getService('09'),
			$this->getService('stubPhpDocProvider'),
			$this->getService('0282'),
			$this->getService('0199'),
			$this->getService('0194'),
			$this->getService('0203'),
			$this->getService('0248'),
			$this->getService('0211'),
			$this->getService('typeSpecifier'),
			$this->getService('0217'),
			$this->getService('0313'),
			$this->getService('0220'),
			$this->getService('0214'),
			$this->getService('0240'),
			true,
			true,
			true,
			[],
			[],
			['stdClass'],
			true,
			false
		);
	}


	public function createService0239(): PHPStan\Analyser\LazyInternalScopeFactory
	{
		return new PHPStan\Analyser\LazyInternalScopeFactory($this->getService('0223'));
	}


	public function createService0240(): PHPStan\Analyser\ScopeFactory
	{
		return new PHPStan\Analyser\ScopeFactory($this->getService('0239'));
	}


	public function createService0241(): PHPStan\Analyser\FileAnalyser
	{
		return new PHPStan\Analyser\FileAnalyser(
			$this->getService('0240'),
			$this->getService('0238'),
			$this->getService('defaultAnalysisParser'),
			$this->getService('0207'),
			$this->getService('0236'),
			$this->getService('0230'),
			$this->getService('0232')
		);
	}


	public function createService0242(): PHPStan\Analyser\RicherScopeGetTypeHelper
	{
		return new PHPStan\Analyser\RicherScopeGetTypeHelper($this->getService('0183'), $this->getService('0312'));
	}


	public function createService0243(): PHPStan\PhpDoc\DefaultStubFilesProvider
	{
		return new PHPStan\PhpDoc\DefaultStubFilesProvider(
			$this->getService('0223'),
			[
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionAttribute.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionClassConstant.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionFunctionAbstract.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionMethod.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionParameter.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionProperty.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/iterable.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ArrayObject.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/WeakReference.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ext-ds.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ImagickPixel.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/PDOStatement.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/date.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ibm_db2.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/mysqli.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/zip.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/dom.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/spl.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/SplObjectStorage.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/Exception.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/arrayFunctions.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/core.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/typeCheckingFunctions.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/Countable.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/file.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Psr/Cache/CacheException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Psr/Cache/CacheItemInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Psr/Cache/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Bundle/FrameworkBundle/Controller/AbstractController.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Bundle/SecurityBundle/DependencyInjection/Security/Factory/AuthenticatorFactoryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Bundle/SecurityBundle/DependencyInjection/Security/Factory/FirewallListenerFactoryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Command.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Exception/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Exception/LogicException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Helper/HelperInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Output/OutputInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/DependencyInjection/ContainerBuilder.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/DependencyInjection/Extension/ExtensionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/EventDispatcher/EventDispatcherInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/EventDispatcher/EventSubscriberInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/EventDispatcher/GenericEvent.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/AbstractType.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/ChoiceList/Loader/ChoiceLoaderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/Exception/RuntimeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/Exception/TransformationFailedException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/DataTransformerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormBuilderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormConfigBuilderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormConfigInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormFactoryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormTypeExtensionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormTypeInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormView.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/Cookie.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/HeaderBag.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/ParameterBag.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/Session.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Messenger/StampInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Messenger/Envelope.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/OptionsResolver/Exception/InvalidOptionsException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/OptionsResolver/Options.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Process/Exception/LogicException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Process/Process.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/AccessException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/RuntimeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/UnexpectedTypeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/PropertyAccessor.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/PropertyAccessorInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/PropertyPathInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Acl/Model/AclInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Acl/Model/EntryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Core/Authentication/Token/TokenInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Core/Authorization/Voter/Voter.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Core/Authorization/Voter/VoterInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Encoder/ContextAwareDecoderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Encoder/DecoderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Encoder/EncoderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/BadMethodCallException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/CircularReferenceException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/ExtraAttributesException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/LogicException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/RuntimeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/UnexpectedValueException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/ContextAwareDenormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/ContextAwareNormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/DenormalizableInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/DenormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/NormalizableInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/NormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/Constraint.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/Constraints/Composite.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/Constraints/Compound.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/ConstraintViolationInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/ConstraintViolationListInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Cache/CacheInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Cache/CallbackInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Cache/ItemInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Service/ServiceSubscriberInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Twig/Node/Node.stub',
			],
			['/app']
		);
	}


	public function createService0244(): PHPStan\PhpDoc\ReflectionEnumStubFilesExtension
	{
		return new PHPStan\PhpDoc\ReflectionEnumStubFilesExtension($this->getService('0282'));
	}


	public function createService0245(): PHPStan\PhpDoc\StubValidator
	{
		return new PHPStan\PhpDoc\StubValidator($this->getService('0221'));
	}


	public function createService0246(): PHPStan\PhpDoc\JsonValidateStubFilesExtension
	{
		return new PHPStan\PhpDoc\JsonValidateStubFilesExtension($this->getService('0282'));
	}


	public function createService0247(): PHPStan\PhpDoc\ReflectionClassStubFilesExtension
	{
		return new PHPStan\PhpDoc\ReflectionClassStubFilesExtension($this->getService('0282'));
	}


	public function createService0248(): PHPStan\PhpDoc\PhpDocInheritanceResolver
	{
		return new PHPStan\PhpDoc\PhpDocInheritanceResolver($this->getService('09'), $this->getService('stubPhpDocProvider'));
	}


	public function createService0249(): PHPStan\PhpDoc\ConstExprNodeResolver
	{
		return new PHPStan\PhpDoc\ConstExprNodeResolver($this->getService('0204'), $this->getService('0183'));
	}


	public function createService0250(): PHPStan\PhpDoc\SocketSelectStubFilesExtension
	{
		return new PHPStan\PhpDoc\SocketSelectStubFilesExtension($this->getService('0282'));
	}


	public function createService0251(): PHPStan\PhpDoc\TypeNodeResolver
	{
		return new PHPStan\PhpDoc\TypeNodeResolver(
			$this->getService('0252'),
			$this->getService('0204'),
			$this->getService('05'),
			$this->getService('0228'),
			$this->getService('0183')
		);
	}


	public function createService0252(): PHPStan\PhpDoc\LazyTypeNodeResolverExtensionRegistryProvider
	{
		return new PHPStan\PhpDoc\LazyTypeNodeResolverExtensionRegistryProvider($this->getService('0223'));
	}


	public function createService0253(): PHPStan\PhpDoc\PhpDocNodeResolver
	{
		return new PHPStan\PhpDoc\PhpDocNodeResolver($this->getService('0251'), $this->getService('0249'), $this->getService('0343'));
	}


	public function createService0254(): PHPStan\PhpDoc\TypeStringResolver
	{
		return new PHPStan\PhpDoc\TypeStringResolver($this->getService('0670'), $this->getService('0671'), $this->getService('0251'));
	}


	public function createService0255(): PHPStan\PhpDoc\PhpDocStringResolver
	{
		return new PHPStan\PhpDoc\PhpDocStringResolver($this->getService('0670'), $this->getService('0673'));
	}


	public function createService0256(): PHPStan\Parser\ArrayFindArgVisitor
	{
		return new PHPStan\Parser\ArrayFindArgVisitor;
	}


	public function createService0257(): PHPStan\Parser\VariadicMethodsVisitor
	{
		return new PHPStan\Parser\VariadicMethodsVisitor;
	}


	public function createService0258(): PHPStan\Parser\ImmediatelyInvokedClosureVisitor
	{
		return new PHPStan\Parser\ImmediatelyInvokedClosureVisitor;
	}


	public function createService0259(): PHPStan\Parser\StandaloneThrowExprVisitor
	{
		return new PHPStan\Parser\StandaloneThrowExprVisitor;
	}


	public function createService0260(): PHPStan\Parser\ArrayWalkArgVisitor
	{
		return new PHPStan\Parser\ArrayWalkArgVisitor;
	}


	public function createService0261(): PHPStan\Parser\ClosureBindToVarVisitor
	{
		return new PHPStan\Parser\ClosureBindToVarVisitor;
	}


	public function createService0262(): PHPStan\Parser\ArrayFilterArgVisitor
	{
		return new PHPStan\Parser\ArrayFilterArgVisitor;
	}


	public function createService0263(): PHPStan\Parser\ClosureArgVisitor
	{
		return new PHPStan\Parser\ClosureArgVisitor;
	}


	public function createService0264(): PHPStan\Parser\ImplodeArgVisitor
	{
		return new PHPStan\Parser\ImplodeArgVisitor;
	}


	public function createService0265(): PHPStan\Parser\DeclarePositionVisitor
	{
		return new PHPStan\Parser\DeclarePositionVisitor;
	}


	public function createService0266(): PHPStan\Parser\ClosureBindArgVisitor
	{
		return new PHPStan\Parser\ClosureBindArgVisitor;
	}


	public function createService0267(): PHPStan\Parser\LastConditionVisitor
	{
		return new PHPStan\Parser\LastConditionVisitor;
	}


	public function createService0268(): PHPStan\Parser\TypeTraverserInstanceofVisitor
	{
		return new PHPStan\Parser\TypeTraverserInstanceofVisitor;
	}


	public function createService0269(): PHPStan\Parser\AnonymousClassVisitor
	{
		return new PHPStan\Parser\AnonymousClassVisitor;
	}


	public function createService0270(): PHPStan\Parser\ArrayMapArgVisitor
	{
		return new PHPStan\Parser\ArrayMapArgVisitor;
	}


	public function createService0271(): PHPStan\Parser\MagicConstantParamDefaultVisitor
	{
		return new PHPStan\Parser\MagicConstantParamDefaultVisitor;
	}


	public function createService0272(): PHPStan\Parser\ArrowFunctionArgVisitor
	{
		return new PHPStan\Parser\ArrowFunctionArgVisitor;
	}


	public function createService0273(): PHPStan\Parser\TryCatchTypeVisitor
	{
		return new PHPStan\Parser\TryCatchTypeVisitor;
	}


	public function createService0274(): PHPStan\Parser\ParentStmtTypesVisitor
	{
		return new PHPStan\Parser\ParentStmtTypesVisitor;
	}


	public function createService0275(): PHPStan\Parser\CurlSetOptArgVisitor
	{
		return new PHPStan\Parser\CurlSetOptArgVisitor;
	}


	public function createService0276(): PHPStan\Parser\LexerFactory
	{
		return new PHPStan\Parser\LexerFactory($this->getService('0282'));
	}


	public function createService0277(): PHPStan\Parser\NewAssignedToPropertyVisitor
	{
		return new PHPStan\Parser\NewAssignedToPropertyVisitor;
	}


	public function createService0278(): PHPStan\Parser\VariadicFunctionsVisitor
	{
		return new PHPStan\Parser\VariadicFunctionsVisitor;
	}


	public function createService0279(): PHPStan\Php\ComposerPhpVersionFactory
	{
		return new PHPStan\Php\ComposerPhpVersionFactory(['/app']);
	}


	public function createService0280(): PHPStan\Php\PhpVersionFactoryFactory
	{
		return new PHPStan\Php\PhpVersionFactoryFactory(null, ['/app']);
	}


	public function createService0281(): PHPStan\Php\PhpVersionFactory
	{
		return $this->getService('0280')->create();
	}


	public function createService0282(): PHPStan\Php\PhpVersion
	{
		return $this->getService('0281')->create();
	}


	public function createService0283(): PHPStan\Cache\Cache
	{
		return new PHPStan\Cache\Cache($this->getService('cacheStorage'));
	}


	public function createService0284(): PHPStan\Rules\Classes\LocalTypeAliasesCheck
	{
		return new PHPStan\Rules\Classes\LocalTypeAliasesCheck(
			[],
			$this->getService('reflectionProvider'),
			$this->getService('0251'),
			$this->getService('0317'),
			$this->getService('0295'),
			$this->getService('0343'),
			$this->getService('0350'),
			true,
			true,
			true
		);
	}


	public function createService0285(): PHPStan\Rules\Classes\ConsistentConstructorHelper
	{
		return new PHPStan\Rules\Classes\ConsistentConstructorHelper;
	}


	public function createService0286(): PHPStan\Rules\Classes\MethodTagCheck
	{
		return new PHPStan\Rules\Classes\MethodTagCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0350'),
			$this->getService('0317'),
			$this->getService('0343'),
			true,
			true,
			true
		);
	}


	public function createService0287(): PHPStan\Rules\Classes\MixinCheck
	{
		return new PHPStan\Rules\Classes\MixinCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0350'),
			$this->getService('0317'),
			$this->getService('0343'),
			true,
			true,
			true
		);
	}


	public function createService0288(): PHPStan\Rules\Classes\PropertyTagCheck
	{
		return new PHPStan\Rules\Classes\PropertyTagCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0350'),
			$this->getService('0317'),
			$this->getService('0343'),
			true,
			true,
			true
		);
	}


	public function createService0289(): PHPStan\Rules\Debug\DumpNativeTypeRule
	{
		return new PHPStan\Rules\Debug\DumpNativeTypeRule($this->getService('reflectionProvider'));
	}


	public function createService0290(): PHPStan\Rules\Debug\DebugScopeRule
	{
		return new PHPStan\Rules\Debug\DebugScopeRule($this->getService('reflectionProvider'));
	}


	public function createService0291(): PHPStan\Rules\Debug\DumpTypeRule
	{
		return new PHPStan\Rules\Debug\DumpTypeRule($this->getService('reflectionProvider'));
	}


	public function createService0292(): PHPStan\Rules\Debug\FileAssertRule
	{
		return new PHPStan\Rules\Debug\FileAssertRule($this->getService('reflectionProvider'), $this->getService('0254'));
	}


	public function createService0293(): PHPStan\Rules\Debug\DumpPhpDocTypeRule
	{
		return new PHPStan\Rules\Debug\DumpPhpDocTypeRule($this->getService('reflectionProvider'), $this->getService('0674'));
	}


	public function createService0294(): PHPStan\Rules\Pure\FunctionPurityCheck
	{
		return new PHPStan\Rules\Pure\FunctionPurityCheck;
	}


	public function createService0295(): PHPStan\Rules\ClassNameCheck
	{
		return new PHPStan\Rules\ClassNameCheck(
			$this->getService('0320'),
			$this->getService('0310'),
			$this->getService('reflectionProvider'),
			$this->getService('0223')
		);
	}


	public function createService0296(): PHPStan\Rules\Constants\LazyAlwaysUsedClassConstantsExtensionProvider
	{
		return new PHPStan\Rules\Constants\LazyAlwaysUsedClassConstantsExtensionProvider($this->getService('0223'));
	}


	public function createService0297(): PHPStan\Rules\ParameterCastableToStringCheck
	{
		return new PHPStan\Rules\ParameterCastableToStringCheck($this->getService('0318'));
	}


	public function createService0298(): PHPStan\Rules\NullsafeCheck
	{
		return new PHPStan\Rules\NullsafeCheck;
	}


	public function createService0299(): PHPStan\Rules\AttributesCheck
	{
		return new PHPStan\Rules\AttributesCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0316'),
			$this->getService('0295'),
			false
		);
	}


	public function createService0300(): PHPStan\Rules\Exceptions\DefaultExceptionTypeResolver
	{
		return new PHPStan\Rules\Exceptions\DefaultExceptionTypeResolver(
			$this->getService('reflectionProvider'),
			[],
			['Symfony\Component\Console\Exception\InvalidArgumentException'],
			[],
			[]
		);
	}


	public function createService0301(): PHPStan\Rules\Exceptions\TooWideThrowTypeCheck
	{
		return new PHPStan\Rules\Exceptions\TooWideThrowTypeCheck(true);
	}


	public function createService0302(): PHPStan\Rules\Exceptions\MissingCheckedExceptionInThrowsCheck
	{
		return new PHPStan\Rules\Exceptions\MissingCheckedExceptionInThrowsCheck($this->getService('exceptionTypeResolver'));
	}


	public function createService0303(): PHPStan\Rules\IssetCheck
	{
		return new PHPStan\Rules\IssetCheck($this->getService('0311'), $this->getService('0312'), true, false);
	}


	public function createService0304(): PHPStan\Rules\Playground\NeverRuleHelper
	{
		return new PHPStan\Rules\Playground\NeverRuleHelper;
	}


	public function createService0305(): PHPStan\Rules\FunctionDefinitionCheck
	{
		return new PHPStan\Rules\FunctionDefinitionCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0343'),
			$this->getService('0282'),
			true,
			false
		);
	}


	public function createService0306(): PHPStan\Rules\TooWideTypehints\TooWideTypeCheck
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideTypeCheck(false);
	}


	public function createService0307(): PHPStan\Rules\TooWideTypehints\TooWideParameterOutTypeCheck
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideParameterOutTypeCheck;
	}


	public function createService0308(): PHPStan\Rules\Api\ApiRuleHelper
	{
		return new PHPStan\Rules\Api\ApiRuleHelper;
	}


	public function createService0309(): PHPStan\Rules\Functions\PrintfHelper
	{
		return new PHPStan\Rules\Functions\PrintfHelper($this->getService('0282'));
	}


	public function createService0310(): PHPStan\Rules\ClassForbiddenNameCheck
	{
		return new PHPStan\Rules\ClassForbiddenNameCheck($this->getService('0223'));
	}


	public function createService0311(): PHPStan\Rules\Properties\PropertyDescriptor
	{
		return new PHPStan\Rules\Properties\PropertyDescriptor;
	}


	public function createService0312(): PHPStan\Rules\Properties\PropertyReflectionFinder
	{
		return new PHPStan\Rules\Properties\PropertyReflectionFinder;
	}


	public function createService0313(): PHPStan\Rules\Properties\LazyReadWritePropertiesExtensionProvider
	{
		return new PHPStan\Rules\Properties\LazyReadWritePropertiesExtensionProvider($this->getService('0223'));
	}


	public function createService0314(): PHPStan\Rules\Properties\AccessPropertiesCheck
	{
		return new PHPStan\Rules\Properties\AccessPropertiesCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0318'),
			$this->getService('0282'),
			true,
			false,
			false
		);
	}


	public function createService0315(): PHPStan\Rules\FunctionReturnTypeCheck
	{
		return new PHPStan\Rules\FunctionReturnTypeCheck($this->getService('0318'));
	}


	public function createService0316(): PHPStan\Rules\FunctionCallParametersCheck
	{
		return new PHPStan\Rules\FunctionCallParametersCheck(
			$this->getService('0318'),
			$this->getService('0298'),
			$this->getService('0343'),
			$this->getService('0312'),
			true,
			true,
			true,
			true
		);
	}


	public function createService0317(): PHPStan\Rules\MissingTypehintCheck
	{
		return new PHPStan\Rules\MissingTypehintCheck(false, ['DOMNamedNodeMap']);
	}


	public function createService0318(): PHPStan\Rules\RuleLevelHelper
	{
		return new PHPStan\Rules\RuleLevelHelper(
			$this->getService('reflectionProvider'),
			false,
			false,
			false,
			false,
			false,
			false,
			true
		);
	}


	public function createService0319(): PHPStan\Rules\InternalTag\RestrictedInternalUsageHelper
	{
		return new PHPStan\Rules\InternalTag\RestrictedInternalUsageHelper;
	}


	public function createService0320(): PHPStan\Rules\ClassCaseSensitivityCheck
	{
		return new PHPStan\Rules\ClassCaseSensitivityCheck($this->getService('reflectionProvider'), false);
	}


	public function createService0321(): PHPStan\Rules\UnusedFunctionParametersCheck
	{
		return new PHPStan\Rules\UnusedFunctionParametersCheck($this->getService('reflectionProvider'), false);
	}


	public function createService0322(): PHPStan\Rules\Arrays\NonexistentOffsetInArrayDimFetchCheck
	{
		return new PHPStan\Rules\Arrays\NonexistentOffsetInArrayDimFetchCheck($this->getService('0318'), false, false, false);
	}


	public function createService0323(): PHPStan\Rules\Methods\MethodParameterComparisonHelper
	{
		return new PHPStan\Rules\Methods\MethodParameterComparisonHelper($this->getService('0282'));
	}


	public function createService0324(): PHPStan\Rules\Methods\MethodVisibilityComparisonHelper
	{
		return new PHPStan\Rules\Methods\MethodVisibilityComparisonHelper;
	}


	public function createService0325(): PHPStan\Rules\Methods\LazyAlwaysUsedMethodExtensionProvider
	{
		return new PHPStan\Rules\Methods\LazyAlwaysUsedMethodExtensionProvider($this->getService('0223'));
	}


	public function createService0326(): PHPStan\Rules\Methods\StaticMethodCallCheck
	{
		return new PHPStan\Rules\Methods\StaticMethodCallCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0318'),
			$this->getService('0295'),
			false,
			true,
			true
		);
	}


	public function createService0327(): PHPStan\Rules\Methods\MethodPrototypeFinder
	{
		return new PHPStan\Rules\Methods\MethodPrototypeFinder($this->getService('0282'), $this->getService('0679'));
	}


	public function createService0328(): PHPStan\Rules\Methods\MethodCallCheck
	{
		return new PHPStan\Rules\Methods\MethodCallCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0318'),
			false,
			true
		);
	}


	public function createService0329(): PHPStan\Rules\RestrictedUsage\RestrictedStaticMethodUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedStaticMethodUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider'),
			$this->getService('0318')
		);
	}


	public function createService0330(): PHPStan\Rules\RestrictedUsage\RestrictedPropertyUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedPropertyUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0331(): PHPStan\Rules\RestrictedUsage\RestrictedFunctionUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedFunctionUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0332(): PHPStan\Rules\RestrictedUsage\RestrictedMethodCallableUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedMethodCallableUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0333(): PHPStan\Rules\RestrictedUsage\RestrictedMethodUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedMethodUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0334(): PHPStan\Rules\RestrictedUsage\RestrictedUsageOfDeprecatedStringCastRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedUsageOfDeprecatedStringCastRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0335(): PHPStan\Rules\RestrictedUsage\RestrictedFunctionCallableUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedFunctionCallableUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0336(): PHPStan\Rules\RestrictedUsage\RestrictedClassConstantUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedClassConstantUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider'),
			$this->getService('0318')
		);
	}


	public function createService0337(): PHPStan\Rules\RestrictedUsage\RestrictedStaticPropertyUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedStaticPropertyUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider'),
			$this->getService('0318')
		);
	}


	public function createService0338(): PHPStan\Rules\RestrictedUsage\RestrictedStaticMethodCallableUsageRule
	{
		return new PHPStan\Rules\RestrictedUsage\RestrictedStaticMethodCallableUsageRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider'),
			$this->getService('0318')
		);
	}


	public function createService0339(): PHPStan\Rules\PhpDoc\ConditionalReturnTypeRuleHelper
	{
		return new PHPStan\Rules\PhpDoc\ConditionalReturnTypeRuleHelper;
	}


	public function createService0340(): PHPStan\Rules\PhpDoc\RequireExtendsCheck
	{
		return new PHPStan\Rules\PhpDoc\RequireExtendsCheck($this->getService('0295'), true, true);
	}


	public function createService0341(): PHPStan\Rules\PhpDoc\IncompatiblePhpDocTypeCheck
	{
		return new PHPStan\Rules\PhpDoc\IncompatiblePhpDocTypeCheck(
			$this->getService('0350'),
			$this->getService('0343'),
			$this->getService('0345')
		);
	}


	public function createService0342(): PHPStan\Rules\PhpDoc\VarTagTypeRuleHelper
	{
		return new PHPStan\Rules\PhpDoc\VarTagTypeRuleHelper(
			$this->getService('0251'),
			$this->getService('09'),
			$this->getService('reflectionProvider'),
			false,
			false
		);
	}


	public function createService0343(): PHPStan\Rules\PhpDoc\UnresolvableTypeHelper
	{
		return new PHPStan\Rules\PhpDoc\UnresolvableTypeHelper;
	}


	public function createService0344(): PHPStan\Rules\PhpDoc\AssertRuleHelper
	{
		return new PHPStan\Rules\PhpDoc\AssertRuleHelper(
			$this->getService('reflectionProvider'),
			$this->getService('0343'),
			$this->getService('0295'),
			$this->getService('0317'),
			$this->getService('0350'),
			true,
			true
		);
	}


	public function createService0345(): PHPStan\Rules\PhpDoc\GenericCallableRuleHelper
	{
		return new PHPStan\Rules\PhpDoc\GenericCallableRuleHelper($this->getService('0348'));
	}


	public function createService0346(): PHPStan\Rules\Comparison\ConstantConditionRuleHelper
	{
		return new PHPStan\Rules\Comparison\ConstantConditionRuleHelper($this->getService('0347'), false);
	}


	public function createService0347(): PHPStan\Rules\Comparison\ImpossibleCheckTypeHelper
	{
		return new PHPStan\Rules\Comparison\ImpossibleCheckTypeHelper(
			$this->getService('reflectionProvider'),
			$this->getService('typeSpecifier'),
			['stdClass'],
			false
		);
	}


	public function createService0348(): PHPStan\Rules\Generics\TemplateTypeCheck
	{
		return new PHPStan\Rules\Generics\TemplateTypeCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0350'),
			$this->getService('07'),
			true
		);
	}


	public function createService0349(): PHPStan\Rules\Generics\CrossCheckInterfacesHelper
	{
		return new PHPStan\Rules\Generics\CrossCheckInterfacesHelper;
	}


	public function createService0350(): PHPStan\Rules\Generics\GenericObjectTypeCheck
	{
		return new PHPStan\Rules\Generics\GenericObjectTypeCheck;
	}


	public function createService0351(): PHPStan\Rules\Generics\MethodTagTemplateTypeCheck
	{
		return new PHPStan\Rules\Generics\MethodTagTemplateTypeCheck($this->getService('09'), $this->getService('0348'));
	}


	public function createService0352(): PHPStan\Rules\Generics\VarianceCheck
	{
		return new PHPStan\Rules\Generics\VarianceCheck;
	}


	public function createService0353(): PHPStan\Rules\Generics\GenericAncestorsCheck
	{
		return new PHPStan\Rules\Generics\GenericAncestorsCheck(
			$this->getService('reflectionProvider'),
			$this->getService('0350'),
			$this->getService('0352'),
			$this->getService('0343'),
			['DOMNamedNodeMap'],
			true
		);
	}


	public function createService0354(): PHPStan\Collectors\RegistryFactory
	{
		return new PHPStan\Collectors\RegistryFactory($this->getService('0223'));
	}


	public function createService0355(): PHPStan\Collectors\Registry
	{
		return $this->getService('0354')->create();
	}


	public function createService0356(): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedPsrAutoloaderLocatorFactory
	{
		return new class ($this) implements PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedPsrAutoloaderLocatorFactory {
			private $container;


			public function __construct(Container_be215ac20a $container)
			{
				$this->container = $container;
			}


			public function create(PHPStan\BetterReflection\SourceLocator\Type\Composer\Psr\PsrAutoloaderMapping $mapping): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedPsrAutoloaderLocator
			{
				return new PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedPsrAutoloaderLocator($mapping, $this->container->getService('0188'));
			}
		};
	}


	public function createService0357(): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocatorFactory
	{
		return new class ($this) implements PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocatorFactory {
			private $container;


			public function __construct(Container_be215ac20a $container)
			{
				$this->container = $container;
			}


			public function create(string $fileName): PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocator
			{
				return new PHPStan\Reflection\BetterReflection\SourceLocator\OptimizedSingleFileSourceLocator(
					$this->container->getService('0191'),
					$fileName
				);
			}
		};
	}


	public function createService0358(): PHPStan\Reflection\FunctionReflectionFactory
	{
		return new class ($this) implements PHPStan\Reflection\FunctionReflectionFactory {
			private $container;


			public function __construct(Container_be215ac20a $container)
			{
				$this->container = $container;
			}


			public function create(
				PHPStan\BetterReflection\Reflection\Adapter\ReflectionFunction $reflection,
				PHPStan\Type\Generic\TemplateTypeMap $templateTypeMap,
				array $phpDocParameterTypes,
				?PHPStan\Type\Type $phpDocReturnType,
				?PHPStan\Type\Type $phpDocThrowType,
				?string $deprecatedDescription,
				bool $isDeprecated,
				bool $isInternal,
				?string $filename,
				?bool $isPure,
				PHPStan\Reflection\Assertions $asserts,
				bool $acceptsNamedArguments,
				?string $phpDocComment,
				array $phpDocParameterOutTypes,
				array $phpDocParameterImmediatelyInvokedCallable,
				array $phpDocParameterClosureThisTypes,
				array $attributes
			): PHPStan\Reflection\Php\PhpFunctionReflection {
				return new PHPStan\Reflection\Php\PhpFunctionReflection(
					$this->container->getService('0183'),
					$reflection,
					$this->container->getService('defaultAnalysisParser'),
					$this->container->getService('0203'),
					$templateTypeMap,
					$phpDocParameterTypes,
					$phpDocReturnType,
					$phpDocThrowType,
					$deprecatedDescription,
					$isDeprecated,
					$isInternal,
					$filename,
					$isPure,
					$asserts,
					$acceptsNamedArguments,
					$phpDocComment,
					$phpDocParameterOutTypes,
					$phpDocParameterImmediatelyInvokedCallable,
					$phpDocParameterClosureThisTypes,
					$attributes
				);
			}
		};
	}


	public function createService0359(): PHPStan\Reflection\Php\PhpMethodReflectionFactory
	{
		return new class ($this) implements PHPStan\Reflection\Php\PhpMethodReflectionFactory {
			private $container;


			public function __construct(Container_be215ac20a $container)
			{
				$this->container = $container;
			}


			public function create(
				PHPStan\Reflection\ClassReflection $declaringClass,
				?PHPStan\Reflection\ClassReflection $declaringTrait,
				PHPStan\BetterReflection\Reflection\Adapter\ReflectionMethod $reflection,
				PHPStan\Type\Generic\TemplateTypeMap $templateTypeMap,
				array $phpDocParameterTypes,
				?PHPStan\Type\Type $phpDocReturnType,
				?PHPStan\Type\Type $phpDocThrowType,
				?string $deprecatedDescription,
				bool $isDeprecated,
				bool $isInternal,
				bool $isFinal,
				?bool $isPure,
				PHPStan\Reflection\Assertions $asserts,
				?PHPStan\Type\Type $selfOutType,
				?string $phpDocComment,
				array $phpDocParameterOutTypes,
				array $immediatelyInvokedCallableParameters,
				array $phpDocClosureThisTypeParameters,
				bool $acceptsNamedArguments,
				array $attributes
			): PHPStan\Reflection\Php\PhpMethodReflection {
				return new PHPStan\Reflection\Php\PhpMethodReflection(
					$this->container->getService('0183'),
					$declaringClass,
					$declaringTrait,
					$reflection,
					$this->container->getService('reflectionProvider'),
					$this->container->getService('0203'),
					$this->container->getService('defaultAnalysisParser'),
					$templateTypeMap,
					$phpDocParameterTypes,
					$phpDocReturnType,
					$phpDocThrowType,
					$deprecatedDescription,
					$isDeprecated,
					$isInternal,
					$isFinal,
					$isPure,
					$asserts,
					$acceptsNamedArguments,
					$selfOutType,
					$phpDocComment,
					$phpDocParameterOutTypes,
					$immediatelyInvokedCallableParameters,
					$phpDocClosureThisTypeParameters,
					$attributes
				);
			}
		};
	}


	public function createService0360(): PHPStan\File\FileExcluderRawFactory
	{
		return new class ($this) implements PHPStan\File\FileExcluderRawFactory {
			private $container;


			public function __construct(Container_be215ac20a $container)
			{
				$this->container = $container;
			}


			public function create(array $analyseExcludes): PHPStan\File\FileExcluder
			{
				return new PHPStan\File\FileExcluder($this->container->getService('0211'), $analyseExcludes);
			}
		};
	}


	public function createService0361(): PHPStan\Analyser\ResultCache\ResultCacheManagerFactory
	{
		return new class ($this) implements PHPStan\Analyser\ResultCache\ResultCacheManagerFactory {
			private $container;


			public function __construct(Container_be215ac20a $container)
			{
				$this->container = $container;
			}


			public function create(array $fileReplacements): PHPStan\Analyser\ResultCache\ResultCacheManager
			{
				return new PHPStan\Analyser\ResultCache\ResultCacheManager(
					$this->container->getService('0223'),
					$this->container->getService('0209'),
					$this->container->getService('fileFinderScan'),
					$this->container->getService('reflectionProvider'),
					$this->container->getService('0243'),
					$this->container->getService('0211'),
					'/app/var/.phpstan-cache/resultCache.php',
					$this->container->getParameter('analysedPaths'),
					$this->container->getParameter('analysedPathsFromConfig'),
					['/app'],
					'6',
					null,
					[
						'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionUnionType.php',
						'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionAttribute.php',
						'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/Attribute85.php',
						'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionIntersectionType.php',
					],
					[],
					[],
					$fileReplacements,
					false,
					[
						['parameters', 'editorUrl'],
						['parameters', 'editorUrlTitle'],
						['parameters', 'errorFormat'],
						['parameters', 'ignoreErrors'],
						['parameters', 'reportUnmatchedIgnoredErrors'],
						['parameters', 'tipsOfTheDay'],
						['parameters', 'parallel'],
						['parameters', 'internalErrorsCountLimit'],
						['parameters', 'cache'],
						['parameters', 'memoryLimitFile'],
						['parameters', 'pro'],
						'parametersSchema',
					],
					7
				);
			}
		};
	}


	public function createService0362(): PHPStan\Rules\Classes\AccessPrivateConstantThroughStaticRule
	{
		return new PHPStan\Rules\Classes\AccessPrivateConstantThroughStaticRule;
	}


	public function createService0363(): PHPStan\Rules\Classes\InstantiationRule
	{
		return new PHPStan\Rules\Classes\InstantiationRule(
			$this->getService('0223'),
			$this->getService('reflectionProvider'),
			$this->getService('0316'),
			$this->getService('0295'),
			$this->getService('0285'),
			true
		);
	}


	public function createService0364(): PHPStan\Rules\Classes\RequireExtendsRule
	{
		return new PHPStan\Rules\Classes\RequireExtendsRule;
	}


	public function createService0365(): PHPStan\Rules\Classes\InstantiationCallableRule
	{
		return new PHPStan\Rules\Classes\InstantiationCallableRule;
	}


	public function createService0366(): PHPStan\Rules\Classes\ExistingClassInTraitUseRule
	{
		return new PHPStan\Rules\Classes\ExistingClassInTraitUseRule(
			$this->getService('0295'),
			$this->getService('reflectionProvider'),
			true
		);
	}


	public function createService0367(): PHPStan\Rules\Classes\PropertyTagTraitUseRule
	{
		return new PHPStan\Rules\Classes\PropertyTagTraitUseRule($this->getService('0288'));
	}


	public function createService0368(): PHPStan\Rules\Classes\ExistingClassesInInterfaceExtendsRule
	{
		return new PHPStan\Rules\Classes\ExistingClassesInInterfaceExtendsRule(
			$this->getService('0295'),
			$this->getService('reflectionProvider'),
			true
		);
	}


	public function createService0369(): PHPStan\Rules\Classes\InvalidPromotedPropertiesRule
	{
		return new PHPStan\Rules\Classes\InvalidPromotedPropertiesRule($this->getService('0282'));
	}


	public function createService0370(): PHPStan\Rules\Classes\LocalTypeTraitUseAliasesRule
	{
		return new PHPStan\Rules\Classes\LocalTypeTraitUseAliasesRule($this->getService('0284'));
	}


	public function createService0371(): PHPStan\Rules\Classes\NonClassAttributeClassRule
	{
		return new PHPStan\Rules\Classes\NonClassAttributeClassRule;
	}


	public function createService0372(): PHPStan\Rules\Classes\ClassConstantAttributesRule
	{
		return new PHPStan\Rules\Classes\ClassConstantAttributesRule($this->getService('0299'));
	}


	public function createService0373(): PHPStan\Rules\Classes\EnumSanityRule
	{
		return new PHPStan\Rules\Classes\EnumSanityRule;
	}


	public function createService0374(): PHPStan\Rules\Classes\MixinRule
	{
		return new PHPStan\Rules\Classes\MixinRule($this->getService('0287'));
	}


	public function createService0375(): PHPStan\Rules\Classes\NewStaticRule
	{
		return new PHPStan\Rules\Classes\NewStaticRule($this->getService('0282'), $this->getService('0285'));
	}


	public function createService0376(): PHPStan\Rules\Classes\ClassConstantRule
	{
		return new PHPStan\Rules\Classes\ClassConstantRule(
			$this->getService('reflectionProvider'),
			$this->getService('0318'),
			$this->getService('0295'),
			$this->getService('0282'),
			false
		);
	}


	public function createService0377(): PHPStan\Rules\Classes\DuplicateDeclarationRule
	{
		return new PHPStan\Rules\Classes\DuplicateDeclarationRule;
	}


	public function createService0378(): PHPStan\Rules\Classes\MixinTraitUseRule
	{
		return new PHPStan\Rules\Classes\MixinTraitUseRule($this->getService('0287'));
	}


	public function createService0379(): PHPStan\Rules\Classes\MethodTagTraitRule
	{
		return new PHPStan\Rules\Classes\MethodTagTraitRule($this->getService('0286'), $this->getService('reflectionProvider'));
	}


	public function createService0380(): PHPStan\Rules\Classes\LocalTypeAliasesRule
	{
		return new PHPStan\Rules\Classes\LocalTypeAliasesRule($this->getService('0284'));
	}


	public function createService0381(): PHPStan\Rules\Classes\LocalTypeTraitAliasesRule
	{
		return new PHPStan\Rules\Classes\LocalTypeTraitAliasesRule($this->getService('0284'), $this->getService('reflectionProvider'));
	}


	public function createService0382(): PHPStan\Rules\Classes\PropertyTagTraitRule
	{
		return new PHPStan\Rules\Classes\PropertyTagTraitRule($this->getService('0288'), $this->getService('reflectionProvider'));
	}


	public function createService0383(): PHPStan\Rules\Classes\MethodTagRule
	{
		return new PHPStan\Rules\Classes\MethodTagRule($this->getService('0286'));
	}


	public function createService0384(): PHPStan\Rules\Classes\ClassAttributesRule
	{
		return new PHPStan\Rules\Classes\ClassAttributesRule($this->getService('0299'));
	}


	public function createService0385(): PHPStan\Rules\Classes\RequireImplementsRule
	{
		return new PHPStan\Rules\Classes\RequireImplementsRule;
	}


	public function createService0386(): PHPStan\Rules\Classes\UnusedConstructorParametersRule
	{
		return new PHPStan\Rules\Classes\UnusedConstructorParametersRule($this->getService('0321'));
	}


	public function createService0387(): PHPStan\Rules\Classes\ImpossibleInstanceOfRule
	{
		return new PHPStan\Rules\Classes\ImpossibleInstanceOfRule($this->getService('0318'), false, false, true);
	}


	public function createService0388(): PHPStan\Rules\Classes\MethodTagTraitUseRule
	{
		return new PHPStan\Rules\Classes\MethodTagTraitUseRule($this->getService('0286'));
	}


	public function createService0389(): PHPStan\Rules\Classes\ExistingClassInInstanceOfRule
	{
		return new PHPStan\Rules\Classes\ExistingClassInInstanceOfRule(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			true,
			true
		);
	}


	public function createService0390(): PHPStan\Rules\Classes\TraitAttributeClassRule
	{
		return new PHPStan\Rules\Classes\TraitAttributeClassRule;
	}


	public function createService0391(): PHPStan\Rules\Classes\ExistingClassInClassExtendsRule
	{
		return new PHPStan\Rules\Classes\ExistingClassInClassExtendsRule(
			$this->getService('0295'),
			$this->getService('reflectionProvider'),
			true
		);
	}


	public function createService0392(): PHPStan\Rules\Classes\ExistingClassesInClassImplementsRule
	{
		return new PHPStan\Rules\Classes\ExistingClassesInClassImplementsRule(
			$this->getService('0295'),
			$this->getService('reflectionProvider'),
			true
		);
	}


	public function createService0393(): PHPStan\Rules\Classes\ExistingClassesInEnumImplementsRule
	{
		return new PHPStan\Rules\Classes\ExistingClassesInEnumImplementsRule(
			$this->getService('0295'),
			$this->getService('reflectionProvider'),
			true
		);
	}


	public function createService0394(): PHPStan\Rules\Classes\AllowedSubTypesRule
	{
		return new PHPStan\Rules\Classes\AllowedSubTypesRule;
	}


	public function createService0395(): PHPStan\Rules\Classes\PropertyTagRule
	{
		return new PHPStan\Rules\Classes\PropertyTagRule($this->getService('0288'));
	}


	public function createService0396(): PHPStan\Rules\Classes\ReadOnlyClassRule
	{
		return new PHPStan\Rules\Classes\ReadOnlyClassRule($this->getService('0282'));
	}


	public function createService0397(): PHPStan\Rules\Classes\MixinTraitRule
	{
		return new PHPStan\Rules\Classes\MixinTraitRule($this->getService('0287'), $this->getService('reflectionProvider'));
	}


	public function createService0398(): PHPStan\Rules\Traits\ConflictingTraitConstantsRule
	{
		return new PHPStan\Rules\Traits\ConflictingTraitConstantsRule(
			$this->getService('0183'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0399(): PHPStan\Rules\Traits\ConstantsInTraitsRule
	{
		return new PHPStan\Rules\Traits\ConstantsInTraitsRule($this->getService('0282'));
	}


	public function createService0400(): PHPStan\Rules\Traits\TraitAttributesRule
	{
		return new PHPStan\Rules\Traits\TraitAttributesRule($this->getService('0299'));
	}


	public function createService0401(): PHPStan\Rules\Traits\NotAnalysedTraitRule
	{
		return new PHPStan\Rules\Traits\NotAnalysedTraitRule;
	}


	public function createService0402(): PHPStan\Rules\Pure\PureFunctionRule
	{
		return new PHPStan\Rules\Pure\PureFunctionRule($this->getService('0294'));
	}


	public function createService0403(): PHPStan\Rules\Pure\PureMethodRule
	{
		return new PHPStan\Rules\Pure\PureMethodRule($this->getService('0294'));
	}


	public function createService0404(): PHPStan\Rules\Types\InvalidTypesInUnionRule
	{
		return new PHPStan\Rules\Types\InvalidTypesInUnionRule;
	}


	public function createService0405(): PHPStan\Rules\Constants\MissingClassConstantTypehintRule
	{
		return new PHPStan\Rules\Constants\MissingClassConstantTypehintRule($this->getService('0317'));
	}


	public function createService0406(): PHPStan\Rules\Constants\OverridingConstantRule
	{
		return new PHPStan\Rules\Constants\OverridingConstantRule(true);
	}


	public function createService0407(): PHPStan\Rules\Constants\ValueAssignedToClassConstantRule
	{
		return new PHPStan\Rules\Constants\ValueAssignedToClassConstantRule;
	}


	public function createService0408(): PHPStan\Rules\Constants\DynamicClassConstantFetchRule
	{
		return new PHPStan\Rules\Constants\DynamicClassConstantFetchRule($this->getService('0282'), $this->getService('0318'));
	}


	public function createService0409(): PHPStan\Rules\Constants\ClassAsClassConstantRule
	{
		return new PHPStan\Rules\Constants\ClassAsClassConstantRule;
	}


	public function createService0410(): PHPStan\Rules\Constants\FinalConstantRule
	{
		return new PHPStan\Rules\Constants\FinalConstantRule($this->getService('0282'));
	}


	public function createService0411(): PHPStan\Rules\Constants\MagicConstantContextRule
	{
		return new PHPStan\Rules\Constants\MagicConstantContextRule;
	}


	public function createService0412(): PHPStan\Rules\Constants\ConstantRule
	{
		return new PHPStan\Rules\Constants\ConstantRule(true);
	}


	public function createService0413(): PHPStan\Rules\Constants\NativeTypedClassConstantRule
	{
		return new PHPStan\Rules\Constants\NativeTypedClassConstantRule($this->getService('0282'));
	}


	public function createService0414(): PHPStan\Rules\Constants\FinalPrivateConstantRule
	{
		return new PHPStan\Rules\Constants\FinalPrivateConstantRule;
	}


	public function createService0415(): PHPStan\Rules\Cast\EchoRule
	{
		return new PHPStan\Rules\Cast\EchoRule($this->getService('0318'));
	}


	public function createService0416(): PHPStan\Rules\Cast\InvalidCastRule
	{
		return new PHPStan\Rules\Cast\InvalidCastRule($this->getService('reflectionProvider'), $this->getService('0318'));
	}


	public function createService0417(): PHPStan\Rules\Cast\VoidCastRule
	{
		return new PHPStan\Rules\Cast\VoidCastRule;
	}


	public function createService0418(): PHPStan\Rules\Cast\PrintRule
	{
		return new PHPStan\Rules\Cast\PrintRule($this->getService('0318'));
	}


	public function createService0419(): PHPStan\Rules\Cast\UnsetCastRule
	{
		return new PHPStan\Rules\Cast\UnsetCastRule($this->getService('0282'));
	}


	public function createService0420(): PHPStan\Rules\Cast\InvalidPartOfEncapsedStringRule
	{
		return new PHPStan\Rules\Cast\InvalidPartOfEncapsedStringRule($this->getService('0227'), $this->getService('0318'));
	}


	public function createService0421(): PHPStan\Rules\Namespaces\ExistingNamesInUseRule
	{
		return new PHPStan\Rules\Namespaces\ExistingNamesInUseRule(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			false,
			true
		);
	}


	public function createService0422(): PHPStan\Rules\Namespaces\ExistingNamesInGroupUseRule
	{
		return new PHPStan\Rules\Namespaces\ExistingNamesInGroupUseRule(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			false,
			true
		);
	}


	public function createService0423(): PHPStan\Rules\Exceptions\ThrowsVoidMethodWithExplicitThrowPointRule
	{
		return new PHPStan\Rules\Exceptions\ThrowsVoidMethodWithExplicitThrowPointRule(
			$this->getService('exceptionTypeResolver'),
			false
		);
	}


	public function createService0424(): PHPStan\Rules\Exceptions\ThrowExpressionRule
	{
		return new PHPStan\Rules\Exceptions\ThrowExpressionRule($this->getService('0282'));
	}


	public function createService0425(): PHPStan\Rules\Exceptions\CatchWithUnthrownExceptionRule
	{
		return new PHPStan\Rules\Exceptions\CatchWithUnthrownExceptionRule($this->getService('exceptionTypeResolver'), true);
	}


	public function createService0426(): PHPStan\Rules\Exceptions\ThrowsVoidPropertyHookWithExplicitThrowPointRule
	{
		return new PHPStan\Rules\Exceptions\ThrowsVoidPropertyHookWithExplicitThrowPointRule(
			$this->getService('exceptionTypeResolver'),
			false
		);
	}


	public function createService0427(): PHPStan\Rules\Exceptions\OverwrittenExitPointByFinallyRule
	{
		return new PHPStan\Rules\Exceptions\OverwrittenExitPointByFinallyRule;
	}


	public function createService0428(): PHPStan\Rules\Exceptions\CaughtExceptionExistenceRule
	{
		return new PHPStan\Rules\Exceptions\CaughtExceptionExistenceRule(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			true,
			true
		);
	}


	public function createService0429(): PHPStan\Rules\Exceptions\ThrowExprTypeRule
	{
		return new PHPStan\Rules\Exceptions\ThrowExprTypeRule($this->getService('0318'));
	}


	public function createService0430(): PHPStan\Rules\Exceptions\ThrowsVoidFunctionWithExplicitThrowPointRule
	{
		return new PHPStan\Rules\Exceptions\ThrowsVoidFunctionWithExplicitThrowPointRule(
			$this->getService('exceptionTypeResolver'),
			false
		);
	}


	public function createService0431(): PHPStan\Rules\Exceptions\NoncapturingCatchRule
	{
		return new PHPStan\Rules\Exceptions\NoncapturingCatchRule;
	}


	public function createService0432(): PHPStan\Rules\Generators\YieldInGeneratorRule
	{
		return new PHPStan\Rules\Generators\YieldInGeneratorRule(false);
	}


	public function createService0433(): PHPStan\Rules\Generators\YieldTypeRule
	{
		return new PHPStan\Rules\Generators\YieldTypeRule($this->getService('0318'));
	}


	public function createService0434(): PHPStan\Rules\Generators\YieldFromTypeRule
	{
		return new PHPStan\Rules\Generators\YieldFromTypeRule($this->getService('0318'), false);
	}


	public function createService0435(): PHPStan\Rules\DeadCode\UnusedPrivateMethodRule
	{
		return new PHPStan\Rules\DeadCode\UnusedPrivateMethodRule($this->getService('0325'));
	}


	public function createService0436(): PHPStan\Rules\DeadCode\CallToStaticMethodStatementWithoutImpurePointsRule
	{
		return new PHPStan\Rules\DeadCode\CallToStaticMethodStatementWithoutImpurePointsRule;
	}


	public function createService0437(): PHPStan\Rules\DeadCode\UnusedPrivatePropertyRule
	{
		return new PHPStan\Rules\DeadCode\UnusedPrivatePropertyRule($this->getService('0313'), [], [], false);
	}


	public function createService0438(): PHPStan\Rules\DeadCode\CallToMethodStatementWithoutImpurePointsRule
	{
		return new PHPStan\Rules\DeadCode\CallToMethodStatementWithoutImpurePointsRule;
	}


	public function createService0439(): PHPStan\Rules\DeadCode\CallToFunctionStatementWithoutImpurePointsRule
	{
		return new PHPStan\Rules\DeadCode\CallToFunctionStatementWithoutImpurePointsRule;
	}


	public function createService0440(): PHPStan\Rules\DeadCode\CallToConstructorStatementWithoutImpurePointsRule
	{
		return new PHPStan\Rules\DeadCode\CallToConstructorStatementWithoutImpurePointsRule;
	}


	public function createService0441(): PHPStan\Rules\DeadCode\UnreachableStatementRule
	{
		return new PHPStan\Rules\DeadCode\UnreachableStatementRule;
	}


	public function createService0442(): PHPStan\Rules\DeadCode\UnusedPrivateConstantRule
	{
		return new PHPStan\Rules\DeadCode\UnusedPrivateConstantRule($this->getService('0296'));
	}


	public function createService0443(): PHPStan\Rules\DeadCode\NoopRule
	{
		return new PHPStan\Rules\DeadCode\NoopRule($this->getService('0227'));
	}


	public function createService0444(): PHPStan\Rules\TooWideTypehints\TooWideFunctionParameterOutTypeRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideFunctionParameterOutTypeRule($this->getService('0307'));
	}


	public function createService0445(): PHPStan\Rules\TooWideTypehints\TooWideArrowFunctionReturnTypehintRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideArrowFunctionReturnTypehintRule($this->getService('0306'));
	}


	public function createService0446(): PHPStan\Rules\TooWideTypehints\TooWideMethodParameterOutTypeRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideMethodParameterOutTypeRule($this->getService('0307'), false);
	}


	public function createService0447(): PHPStan\Rules\TooWideTypehints\TooWidePropertyTypeRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWidePropertyTypeRule(
			$this->getService('0313'),
			$this->getService('0312'),
			$this->getService('0306')
		);
	}


	public function createService0448(): PHPStan\Rules\TooWideTypehints\TooWideMethodReturnTypehintRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideMethodReturnTypehintRule(false, $this->getService('0306'));
	}


	public function createService0449(): PHPStan\Rules\TooWideTypehints\TooWideFunctionReturnTypehintRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideFunctionReturnTypehintRule($this->getService('0306'));
	}


	public function createService0450(): PHPStan\Rules\TooWideTypehints\TooWideClosureReturnTypehintRule
	{
		return new PHPStan\Rules\TooWideTypehints\TooWideClosureReturnTypehintRule($this->getService('0306'));
	}


	public function createService0451(): PHPStan\Rules\Api\ApiInterfaceExtendsRule
	{
		return new PHPStan\Rules\Api\ApiInterfaceExtendsRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0452(): PHPStan\Rules\Api\ApiClassImplementsRule
	{
		return new PHPStan\Rules\Api\ApiClassImplementsRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0453(): PHPStan\Rules\Api\RuntimeReflectionFunctionRule
	{
		return new PHPStan\Rules\Api\RuntimeReflectionFunctionRule($this->getService('reflectionProvider'));
	}


	public function createService0454(): PHPStan\Rules\Api\PhpStanNamespaceIn3rdPartyPackageRule
	{
		return new PHPStan\Rules\Api\PhpStanNamespaceIn3rdPartyPackageRule($this->getService('0308'));
	}


	public function createService0455(): PHPStan\Rules\Api\GetTemplateTypeRule
	{
		return new PHPStan\Rules\Api\GetTemplateTypeRule($this->getService('reflectionProvider'));
	}


	public function createService0456(): PHPStan\Rules\Api\OldPhpParser4ClassRule
	{
		return new PHPStan\Rules\Api\OldPhpParser4ClassRule;
	}


	public function createService0457(): PHPStan\Rules\Api\ApiTraitUseRule
	{
		return new PHPStan\Rules\Api\ApiTraitUseRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0458(): PHPStan\Rules\Api\ApiMethodCallRule
	{
		return new PHPStan\Rules\Api\ApiMethodCallRule($this->getService('0308'));
	}


	public function createService0459(): PHPStan\Rules\Api\ApiInstantiationRule
	{
		return new PHPStan\Rules\Api\ApiInstantiationRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0460(): PHPStan\Rules\Api\ApiInstanceofRule
	{
		return new PHPStan\Rules\Api\ApiInstanceofRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0461(): PHPStan\Rules\Api\RuntimeReflectionInstantiationRule
	{
		return new PHPStan\Rules\Api\RuntimeReflectionInstantiationRule($this->getService('reflectionProvider'));
	}


	public function createService0462(): PHPStan\Rules\Api\ApiInstanceofTypeRule
	{
		return new PHPStan\Rules\Api\ApiInstanceofTypeRule($this->getService('reflectionProvider'));
	}


	public function createService0463(): PHPStan\Rules\Api\ApiClassConstFetchRule
	{
		return new PHPStan\Rules\Api\ApiClassConstFetchRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0464(): PHPStan\Rules\Api\ApiClassExtendsRule
	{
		return new PHPStan\Rules\Api\ApiClassExtendsRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0465(): PHPStan\Rules\Api\NodeConnectingVisitorAttributesRule
	{
		return new PHPStan\Rules\Api\NodeConnectingVisitorAttributesRule;
	}


	public function createService0466(): PHPStan\Rules\Api\ApiStaticCallRule
	{
		return new PHPStan\Rules\Api\ApiStaticCallRule($this->getService('0308'), $this->getService('reflectionProvider'));
	}


	public function createService0467(): PHPStan\Rules\Functions\PrintfParametersRule
	{
		return new PHPStan\Rules\Functions\PrintfParametersRule($this->getService('0309'), $this->getService('reflectionProvider'));
	}


	public function createService0468(): PHPStan\Rules\Functions\ExistingClassesInTypehintsRule
	{
		return new PHPStan\Rules\Functions\ExistingClassesInTypehintsRule($this->getService('0305'));
	}


	public function createService0469(): PHPStan\Rules\Functions\IncompatibleDefaultParameterTypeRule
	{
		return new PHPStan\Rules\Functions\IncompatibleDefaultParameterTypeRule;
	}


	public function createService0470(): PHPStan\Rules\Functions\SortParameterCastableToStringRule
	{
		return new PHPStan\Rules\Functions\SortParameterCastableToStringRule(
			$this->getService('reflectionProvider'),
			$this->getService('0297')
		);
	}


	public function createService0471(): PHPStan\Rules\Functions\CallToFunctionStatementWithNoDiscardRule
	{
		return new PHPStan\Rules\Functions\CallToFunctionStatementWithNoDiscardRule($this->getService('reflectionProvider'));
	}


	public function createService0472(): PHPStan\Rules\Functions\InnerFunctionRule
	{
		return new PHPStan\Rules\Functions\InnerFunctionRule;
	}


	public function createService0473(): PHPStan\Rules\Functions\ImplodeParameterCastableToStringRule
	{
		return new PHPStan\Rules\Functions\ImplodeParameterCastableToStringRule(
			$this->getService('reflectionProvider'),
			$this->getService('0297')
		);
	}


	public function createService0474(): PHPStan\Rules\Functions\ArrowFunctionAttributesRule
	{
		return new PHPStan\Rules\Functions\ArrowFunctionAttributesRule($this->getService('0299'));
	}


	public function createService0475(): PHPStan\Rules\Functions\MissingFunctionReturnTypehintRule
	{
		return new PHPStan\Rules\Functions\MissingFunctionReturnTypehintRule($this->getService('0317'));
	}


	public function createService0476(): PHPStan\Rules\Functions\ClosureAttributesRule
	{
		return new PHPStan\Rules\Functions\ClosureAttributesRule($this->getService('0299'));
	}


	public function createService0477(): PHPStan\Rules\Functions\FunctionAttributesRule
	{
		return new PHPStan\Rules\Functions\FunctionAttributesRule($this->getService('0299'));
	}


	public function createService0478(): PHPStan\Rules\Functions\ArrowFunctionReturnTypeRule
	{
		return new PHPStan\Rules\Functions\ArrowFunctionReturnTypeRule($this->getService('0315'));
	}


	public function createService0479(): PHPStan\Rules\Functions\ReturnNullsafeByRefRule
	{
		return new PHPStan\Rules\Functions\ReturnNullsafeByRefRule($this->getService('0298'));
	}


	public function createService0480(): PHPStan\Rules\Functions\CallUserFuncRule
	{
		return new PHPStan\Rules\Functions\CallUserFuncRule($this->getService('reflectionProvider'), $this->getService('0316'));
	}


	public function createService0481(): PHPStan\Rules\Functions\UnusedClosureUsesRule
	{
		return new PHPStan\Rules\Functions\UnusedClosureUsesRule($this->getService('0321'));
	}


	public function createService0482(): PHPStan\Rules\Functions\VariadicParametersDeclarationRule
	{
		return new PHPStan\Rules\Functions\VariadicParametersDeclarationRule;
	}


	public function createService0483(): PHPStan\Rules\Functions\CallToFunctionParametersRule
	{
		return new PHPStan\Rules\Functions\CallToFunctionParametersRule(
			$this->getService('reflectionProvider'),
			$this->getService('0316')
		);
	}


	public function createService0484(): PHPStan\Rules\Functions\MissingFunctionParameterTypehintRule
	{
		return new PHPStan\Rules\Functions\MissingFunctionParameterTypehintRule($this->getService('0317'));
	}


	public function createService0485(): PHPStan\Rules\Functions\ParamAttributesRule
	{
		return new PHPStan\Rules\Functions\ParamAttributesRule($this->getService('0299'));
	}


	public function createService0486(): PHPStan\Rules\Functions\ArrayFilterRule
	{
		return new PHPStan\Rules\Functions\ArrayFilterRule($this->getService('reflectionProvider'), false, true);
	}


	public function createService0487(): PHPStan\Rules\Functions\ExistingClassesInArrowFunctionTypehintsRule
	{
		return new PHPStan\Rules\Functions\ExistingClassesInArrowFunctionTypehintsRule(
			$this->getService('0305'),
			$this->getService('0282')
		);
	}


	public function createService0488(): PHPStan\Rules\Functions\InvalidLexicalVariablesInClosureUseRule
	{
		return new PHPStan\Rules\Functions\InvalidLexicalVariablesInClosureUseRule;
	}


	public function createService0489(): PHPStan\Rules\Functions\ReturnTypeRule
	{
		return new PHPStan\Rules\Functions\ReturnTypeRule($this->getService('0315'));
	}


	public function createService0490(): PHPStan\Rules\Functions\ParameterCastableToStringRule
	{
		return new PHPStan\Rules\Functions\ParameterCastableToStringRule(
			$this->getService('reflectionProvider'),
			$this->getService('0297')
		);
	}


	public function createService0491(): PHPStan\Rules\Functions\CallToFunctionStatementWithoutSideEffectsRule
	{
		return new PHPStan\Rules\Functions\CallToFunctionStatementWithoutSideEffectsRule($this->getService('reflectionProvider'));
	}


	public function createService0492(): PHPStan\Rules\Functions\ArrowFunctionReturnNullsafeByRefRule
	{
		return new PHPStan\Rules\Functions\ArrowFunctionReturnNullsafeByRefRule($this->getService('0298'));
	}


	public function createService0493(): PHPStan\Rules\Functions\DefineParametersRule
	{
		return new PHPStan\Rules\Functions\DefineParametersRule($this->getService('0282'));
	}


	public function createService0494(): PHPStan\Rules\Functions\UselessFunctionReturnValueRule
	{
		return new PHPStan\Rules\Functions\UselessFunctionReturnValueRule($this->getService('reflectionProvider'));
	}


	public function createService0495(): PHPStan\Rules\Functions\IncompatibleArrowFunctionDefaultParameterTypeRule
	{
		return new PHPStan\Rules\Functions\IncompatibleArrowFunctionDefaultParameterTypeRule;
	}


	public function createService0496(): PHPStan\Rules\Functions\CallToNonExistentFunctionRule
	{
		return new PHPStan\Rules\Functions\CallToNonExistentFunctionRule($this->getService('reflectionProvider'), false, true);
	}


	public function createService0497(): PHPStan\Rules\Functions\FunctionCallableRule
	{
		return new PHPStan\Rules\Functions\FunctionCallableRule(
			$this->getService('reflectionProvider'),
			$this->getService('0318'),
			$this->getService('0282'),
			false,
			false
		);
	}


	public function createService0498(): PHPStan\Rules\Functions\ArrayValuesRule
	{
		return new PHPStan\Rules\Functions\ArrayValuesRule($this->getService('reflectionProvider'), false, true);
	}


	public function createService0499(): PHPStan\Rules\Functions\PrintfArrayParametersRule
	{
		return new PHPStan\Rules\Functions\PrintfArrayParametersRule($this->getService('0309'), $this->getService('reflectionProvider'));
	}


	public function createService0500(): PHPStan\Rules\Functions\ClosureReturnTypeRule
	{
		return new PHPStan\Rules\Functions\ClosureReturnTypeRule($this->getService('0315'));
	}


	public function createService0501(): PHPStan\Rules\Functions\IncompatibleClosureDefaultParameterTypeRule
	{
		return new PHPStan\Rules\Functions\IncompatibleClosureDefaultParameterTypeRule;
	}


	public function createService0502(): PHPStan\Rules\Functions\RandomIntParametersRule
	{
		return new PHPStan\Rules\Functions\RandomIntParametersRule(
			$this->getService('reflectionProvider'),
			$this->getService('0282'),
			false
		);
	}


	public function createService0503(): PHPStan\Rules\Functions\RedefinedParametersRule
	{
		return new PHPStan\Rules\Functions\RedefinedParametersRule;
	}


	public function createService0504(): PHPStan\Rules\Functions\CallCallablesRule
	{
		return new PHPStan\Rules\Functions\CallCallablesRule($this->getService('0316'), $this->getService('0318'), false);
	}


	public function createService0505(): PHPStan\Rules\Functions\ExistingClassesInClosureTypehintsRule
	{
		return new PHPStan\Rules\Functions\ExistingClassesInClosureTypehintsRule($this->getService('0305'));
	}


	public function createService0506(): PHPStan\Rules\Whitespace\FileWhitespaceRule
	{
		return new PHPStan\Rules\Whitespace\FileWhitespaceRule;
	}


	public function createService0507(): PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyRule
	{
		return new PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyRule;
	}


	public function createService0508(): PHPStan\Rules\Properties\SetPropertyHookParameterRule
	{
		return new PHPStan\Rules\Properties\SetPropertyHookParameterRule($this->getService('0317'), true, true);
	}


	public function createService0509(): PHPStan\Rules\Properties\ExistingClassesInPropertyHookTypehintsRule
	{
		return new PHPStan\Rules\Properties\ExistingClassesInPropertyHookTypehintsRule($this->getService('0305'));
	}


	public function createService0510(): PHPStan\Rules\Properties\AccessPropertiesRule
	{
		return new PHPStan\Rules\Properties\AccessPropertiesRule($this->getService('0314'));
	}


	public function createService0511(): PHPStan\Rules\Properties\MissingPropertyTypehintRule
	{
		return new PHPStan\Rules\Properties\MissingPropertyTypehintRule($this->getService('0317'));
	}


	public function createService0512(): PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyAssignRefRule
	{
		return new PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyAssignRefRule($this->getService('0312'));
	}


	public function createService0513(): PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyAssignRule
	{
		return new PHPStan\Rules\Properties\ReadOnlyByPhpDocPropertyAssignRule($this->getService('0312'), $this->getService('0184'));
	}


	public function createService0514(): PHPStan\Rules\Properties\GetNonVirtualPropertyHookReadRule
	{
		return new PHPStan\Rules\Properties\GetNonVirtualPropertyHookReadRule;
	}


	public function createService0515(): PHPStan\Rules\Properties\ReadOnlyPropertyAssignRule
	{
		return new PHPStan\Rules\Properties\ReadOnlyPropertyAssignRule($this->getService('0312'), $this->getService('0184'));
	}


	public function createService0516(): PHPStan\Rules\Properties\PropertiesInInterfaceRule
	{
		return new PHPStan\Rules\Properties\PropertiesInInterfaceRule($this->getService('0282'));
	}


	public function createService0517(): PHPStan\Rules\Properties\ExistingClassesInPropertiesRule
	{
		return new PHPStan\Rules\Properties\ExistingClassesInPropertiesRule(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0343'),
			$this->getService('0282'),
			true,
			false,
			true
		);
	}


	public function createService0518(): PHPStan\Rules\Properties\InvalidCallablePropertyTypeRule
	{
		return new PHPStan\Rules\Properties\InvalidCallablePropertyTypeRule;
	}


	public function createService0519(): PHPStan\Rules\Properties\SetNonVirtualPropertyHookAssignRule
	{
		return new PHPStan\Rules\Properties\SetNonVirtualPropertyHookAssignRule;
	}


	public function createService0520(): PHPStan\Rules\Properties\TypesAssignedToPropertiesRule
	{
		return new PHPStan\Rules\Properties\TypesAssignedToPropertiesRule($this->getService('0318'), $this->getService('0312'));
	}


	public function createService0521(): PHPStan\Rules\Properties\OverridingPropertyRule
	{
		return new PHPStan\Rules\Properties\OverridingPropertyRule($this->getService('0282'), true, false);
	}


	public function createService0522(): PHPStan\Rules\Properties\DefaultValueTypesAssignedToPropertiesRule
	{
		return new PHPStan\Rules\Properties\DefaultValueTypesAssignedToPropertiesRule($this->getService('0318'));
	}


	public function createService0523(): PHPStan\Rules\Properties\PropertyHookAttributesRule
	{
		return new PHPStan\Rules\Properties\PropertyHookAttributesRule($this->getService('0299'));
	}


	public function createService0524(): PHPStan\Rules\Properties\ReadingWriteOnlyPropertiesRule
	{
		return new PHPStan\Rules\Properties\ReadingWriteOnlyPropertiesRule(
			$this->getService('0311'),
			$this->getService('0312'),
			$this->getService('0318'),
			false
		);
	}


	public function createService0525(): PHPStan\Rules\Properties\MissingReadOnlyByPhpDocPropertyAssignRule
	{
		return new PHPStan\Rules\Properties\MissingReadOnlyByPhpDocPropertyAssignRule($this->getService('0184'));
	}


	public function createService0526(): PHPStan\Rules\Properties\PropertyAssignRefRule
	{
		return new PHPStan\Rules\Properties\PropertyAssignRefRule($this->getService('0282'), $this->getService('0312'));
	}


	public function createService0527(): PHPStan\Rules\Properties\PropertyAttributesRule
	{
		return new PHPStan\Rules\Properties\PropertyAttributesRule($this->getService('0299'));
	}


	public function createService0528(): PHPStan\Rules\Properties\AccessPropertiesInAssignRule
	{
		return new PHPStan\Rules\Properties\AccessPropertiesInAssignRule($this->getService('0314'));
	}


	public function createService0529(): PHPStan\Rules\Properties\NullsafePropertyFetchRule
	{
		return new PHPStan\Rules\Properties\NullsafePropertyFetchRule;
	}


	public function createService0530(): PHPStan\Rules\Properties\MissingReadOnlyPropertyAssignRule
	{
		return new PHPStan\Rules\Properties\MissingReadOnlyPropertyAssignRule($this->getService('0184'));
	}


	public function createService0531(): PHPStan\Rules\Properties\ReadOnlyPropertyRule
	{
		return new PHPStan\Rules\Properties\ReadOnlyPropertyRule($this->getService('0282'));
	}


	public function createService0532(): PHPStan\Rules\Properties\WritingToReadOnlyPropertiesRule
	{
		return new PHPStan\Rules\Properties\WritingToReadOnlyPropertiesRule(
			$this->getService('0318'),
			$this->getService('0311'),
			$this->getService('0312'),
			false
		);
	}


	public function createService0533(): PHPStan\Rules\Properties\PropertyInClassRule
	{
		return new PHPStan\Rules\Properties\PropertyInClassRule($this->getService('0282'));
	}


	public function createService0534(): PHPStan\Rules\Properties\AccessPrivatePropertyThroughStaticRule
	{
		return new PHPStan\Rules\Properties\AccessPrivatePropertyThroughStaticRule;
	}


	public function createService0535(): PHPStan\Rules\Properties\ReadOnlyPropertyAssignRefRule
	{
		return new PHPStan\Rules\Properties\ReadOnlyPropertyAssignRefRule($this->getService('0312'));
	}


	public function createService0536(): PHPStan\Rules\Properties\AccessStaticPropertiesInAssignRule
	{
		return new PHPStan\Rules\Properties\AccessStaticPropertiesInAssignRule($this->getService('0537'));
	}


	public function createService0537(): PHPStan\Rules\Properties\AccessStaticPropertiesRule
	{
		return new PHPStan\Rules\Properties\AccessStaticPropertiesRule(
			$this->getService('reflectionProvider'),
			$this->getService('0318'),
			$this->getService('0295'),
			true
		);
	}


	public function createService0538(): PHPStan\Rules\Ignore\IgnoreParseErrorRule
	{
		return new PHPStan\Rules\Ignore\IgnoreParseErrorRule;
	}


	public function createService0539(): PHPStan\Rules\Missing\MissingReturnRule
	{
		return new PHPStan\Rules\Missing\MissingReturnRule(false, true);
	}


	public function createService0540(): PHPStan\Rules\Regexp\RegularExpressionPatternRule
	{
		return new PHPStan\Rules\Regexp\RegularExpressionPatternRule($this->getService('0180'));
	}


	public function createService0541(): PHPStan\Rules\Regexp\RegularExpressionQuotingRule
	{
		return new PHPStan\Rules\Regexp\RegularExpressionQuotingRule($this->getService('reflectionProvider'), $this->getService('0180'));
	}


	public function createService0542(): PHPStan\Rules\Names\UsedNamesRule
	{
		return new PHPStan\Rules\Names\UsedNamesRule;
	}


	public function createService0543(): PHPStan\Rules\Arrays\DuplicateKeysInLiteralArraysRule
	{
		return new PHPStan\Rules\Arrays\DuplicateKeysInLiteralArraysRule($this->getService('0227'));
	}


	public function createService0544(): PHPStan\Rules\Arrays\NonexistentOffsetInArrayDimFetchRule
	{
		return new PHPStan\Rules\Arrays\NonexistentOffsetInArrayDimFetchRule(
			$this->getService('0318'),
			$this->getService('0322'),
			false
		);
	}


	public function createService0545(): PHPStan\Rules\Arrays\IterableInForeachRule
	{
		return new PHPStan\Rules\Arrays\IterableInForeachRule($this->getService('0318'));
	}


	public function createService0546(): PHPStan\Rules\Arrays\OffsetAccessWithoutDimForReadingRule
	{
		return new PHPStan\Rules\Arrays\OffsetAccessWithoutDimForReadingRule;
	}


	public function createService0547(): PHPStan\Rules\Arrays\InvalidKeyInArrayDimFetchRule
	{
		return new PHPStan\Rules\Arrays\InvalidKeyInArrayDimFetchRule($this->getService('0318'), false);
	}


	public function createService0548(): PHPStan\Rules\Arrays\OffsetAccessValueAssignmentRule
	{
		return new PHPStan\Rules\Arrays\OffsetAccessValueAssignmentRule($this->getService('0318'));
	}


	public function createService0549(): PHPStan\Rules\Arrays\ArrayUnpackingRule
	{
		return new PHPStan\Rules\Arrays\ArrayUnpackingRule($this->getService('0282'), $this->getService('0318'));
	}


	public function createService0550(): PHPStan\Rules\Arrays\UnpackIterableInArrayRule
	{
		return new PHPStan\Rules\Arrays\UnpackIterableInArrayRule($this->getService('0318'));
	}


	public function createService0551(): PHPStan\Rules\Arrays\OffsetAccessAssignOpRule
	{
		return new PHPStan\Rules\Arrays\OffsetAccessAssignOpRule($this->getService('0318'));
	}


	public function createService0552(): PHPStan\Rules\Arrays\DeadForeachRule
	{
		return new PHPStan\Rules\Arrays\DeadForeachRule;
	}


	public function createService0553(): PHPStan\Rules\Arrays\InvalidKeyInArrayItemRule
	{
		return new PHPStan\Rules\Arrays\InvalidKeyInArrayItemRule(false);
	}


	public function createService0554(): PHPStan\Rules\Arrays\ArrayDestructuringRule
	{
		return new PHPStan\Rules\Arrays\ArrayDestructuringRule($this->getService('0318'), $this->getService('0322'));
	}


	public function createService0555(): PHPStan\Rules\Arrays\OffsetAccessAssignmentRule
	{
		return new PHPStan\Rules\Arrays\OffsetAccessAssignmentRule($this->getService('0318'));
	}


	public function createService0556(): PHPStan\Rules\Methods\MissingMethodReturnTypehintRule
	{
		return new PHPStan\Rules\Methods\MissingMethodReturnTypehintRule($this->getService('0317'));
	}


	public function createService0557(): PHPStan\Rules\Methods\ExistingClassesInTypehintsRule
	{
		return new PHPStan\Rules\Methods\ExistingClassesInTypehintsRule($this->getService('0305'));
	}


	public function createService0558(): PHPStan\Rules\Methods\CallMethodsRule
	{
		return new PHPStan\Rules\Methods\CallMethodsRule($this->getService('0328'), $this->getService('0316'));
	}


	public function createService0559(): PHPStan\Rules\Methods\IncompatibleDefaultParameterTypeRule
	{
		return new PHPStan\Rules\Methods\IncompatibleDefaultParameterTypeRule;
	}


	public function createService0560(): PHPStan\Rules\Methods\CallPrivateMethodThroughStaticRule
	{
		return new PHPStan\Rules\Methods\CallPrivateMethodThroughStaticRule;
	}


	public function createService0561(): PHPStan\Rules\Methods\CallToMethodStatementWithoutSideEffectsRule
	{
		return new PHPStan\Rules\Methods\CallToMethodStatementWithoutSideEffectsRule($this->getService('0318'));
	}


	public function createService0562(): PHPStan\Rules\Methods\CallStaticMethodsRule
	{
		return new PHPStan\Rules\Methods\CallStaticMethodsRule($this->getService('0326'), $this->getService('0316'));
	}


	public function createService0563(): PHPStan\Rules\Methods\AbstractMethodInNonAbstractClassRule
	{
		return new PHPStan\Rules\Methods\AbstractMethodInNonAbstractClassRule;
	}


	public function createService0564(): PHPStan\Rules\Methods\ConstructorReturnTypeRule
	{
		return new PHPStan\Rules\Methods\ConstructorReturnTypeRule;
	}


	public function createService0565(): PHPStan\Rules\Methods\ConsistentConstructorRule
	{
		return new PHPStan\Rules\Methods\ConsistentConstructorRule(
			$this->getService('0285'),
			$this->getService('0323'),
			$this->getService('0324')
		);
	}


	public function createService0566(): PHPStan\Rules\Methods\MethodAttributesRule
	{
		return new PHPStan\Rules\Methods\MethodAttributesRule($this->getService('0299'));
	}


	public function createService0567(): PHPStan\Rules\Methods\AbstractPrivateMethodRule
	{
		return new PHPStan\Rules\Methods\AbstractPrivateMethodRule;
	}


	public function createService0568(): PHPStan\Rules\Methods\NullsafeMethodCallRule
	{
		return new PHPStan\Rules\Methods\NullsafeMethodCallRule;
	}


	public function createService0569(): PHPStan\Rules\Methods\OverridingMethodRule
	{
		return new PHPStan\Rules\Methods\OverridingMethodRule(
			$this->getService('0282'),
			$this->getService('0688'),
			true,
			$this->getService('0323'),
			$this->getService('0324'),
			$this->getService('0327'),
			false
		);
	}


	public function createService0570(): PHPStan\Rules\Methods\ReturnTypeRule
	{
		return new PHPStan\Rules\Methods\ReturnTypeRule($this->getService('0315'));
	}


	public function createService0571(): PHPStan\Rules\Methods\MethodVisibilityInInterfaceRule
	{
		return new PHPStan\Rules\Methods\MethodVisibilityInInterfaceRule;
	}


	public function createService0572(): PHPStan\Rules\Methods\MissingMethodSelfOutTypeRule
	{
		return new PHPStan\Rules\Methods\MissingMethodSelfOutTypeRule($this->getService('0317'));
	}


	public function createService0573(): PHPStan\Rules\Methods\MissingMethodParameterTypehintRule
	{
		return new PHPStan\Rules\Methods\MissingMethodParameterTypehintRule($this->getService('0317'));
	}


	public function createService0574(): PHPStan\Rules\Methods\MissingMagicSerializationMethodsRule
	{
		return new PHPStan\Rules\Methods\MissingMagicSerializationMethodsRule($this->getService('0282'));
	}


	public function createService0575(): PHPStan\Rules\Methods\MethodCallableRule
	{
		return new PHPStan\Rules\Methods\MethodCallableRule($this->getService('0328'), $this->getService('0282'));
	}


	public function createService0576(): PHPStan\Rules\Methods\CallToStaticMethodStatementWithoutSideEffectsRule
	{
		return new PHPStan\Rules\Methods\CallToStaticMethodStatementWithoutSideEffectsRule(
			$this->getService('0318'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0577(): PHPStan\Rules\Methods\StaticMethodCallableRule
	{
		return new PHPStan\Rules\Methods\StaticMethodCallableRule($this->getService('0326'), $this->getService('0282'));
	}


	public function createService0578(): PHPStan\Rules\Methods\FinalPrivateMethodRule
	{
		return new PHPStan\Rules\Methods\FinalPrivateMethodRule;
	}


	public function createService0579(): PHPStan\Rules\Methods\CallToStaticMethodStatementWithNoDiscardRule
	{
		return new PHPStan\Rules\Methods\CallToStaticMethodStatementWithNoDiscardRule(
			$this->getService('0318'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0580(): PHPStan\Rules\Methods\MissingMethodImplementationRule
	{
		return new PHPStan\Rules\Methods\MissingMethodImplementationRule;
	}


	public function createService0581(): PHPStan\Rules\Methods\CallToMethodStatementWithNoDiscardRule
	{
		return new PHPStan\Rules\Methods\CallToMethodStatementWithNoDiscardRule($this->getService('0318'));
	}


	public function createService0582(): PHPStan\Rules\Methods\ConsistentConstructorDeclarationRule
	{
		return new PHPStan\Rules\Methods\ConsistentConstructorDeclarationRule;
	}


	public function createService0583(): PHPStan\Rules\Methods\CallToConstructorStatementWithoutSideEffectsRule
	{
		return new PHPStan\Rules\Methods\CallToConstructorStatementWithoutSideEffectsRule($this->getService('reflectionProvider'));
	}


	public function createService0584(): PHPStan\Rules\DateTimeInstantiationRule
	{
		return new PHPStan\Rules\DateTimeInstantiationRule;
	}


	public function createService0585(): PHPStan\Rules\Keywords\ContinueBreakInLoopRule
	{
		return new PHPStan\Rules\Keywords\ContinueBreakInLoopRule;
	}


	public function createService0586(): PHPStan\Rules\Keywords\DeclareStrictTypesRule
	{
		return new PHPStan\Rules\Keywords\DeclareStrictTypesRule($this->getService('0227'));
	}


	public function createService0587(): PHPStan\Rules\Keywords\RequireFileExistsRule
	{
		return new PHPStan\Rules\Keywords\RequireFileExistsRule('/app');
	}


	public function createService0588(): PHPStan\Rules\PhpDoc\InvalidThrowsPhpDocValueRule
	{
		return new PHPStan\Rules\PhpDoc\InvalidThrowsPhpDocValueRule($this->getService('09'));
	}


	public function createService0589(): PHPStan\Rules\PhpDoc\RequireImplementsDefinitionClassRule
	{
		return new PHPStan\Rules\PhpDoc\RequireImplementsDefinitionClassRule;
	}


	public function createService0590(): PHPStan\Rules\PhpDoc\WrongVariableNameInVarTagRule
	{
		return new PHPStan\Rules\PhpDoc\WrongVariableNameInVarTagRule($this->getService('09'), $this->getService('0342'));
	}


	public function createService0591(): PHPStan\Rules\PhpDoc\InvalidPhpDocVarTagTypeRule
	{
		return new PHPStan\Rules\PhpDoc\InvalidPhpDocVarTagTypeRule(
			$this->getService('09'),
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			$this->getService('0350'),
			$this->getService('0317'),
			$this->getService('0343'),
			true,
			true,
			true
		);
	}


	public function createService0592(): PHPStan\Rules\PhpDoc\IncompatibleClassConstantPhpDocTypeRule
	{
		return new PHPStan\Rules\PhpDoc\IncompatibleClassConstantPhpDocTypeRule($this->getService('0350'), $this->getService('0343'));
	}


	public function createService0593(): PHPStan\Rules\PhpDoc\IncompatiblePhpDocTypeRule
	{
		return new PHPStan\Rules\PhpDoc\IncompatiblePhpDocTypeRule($this->getService('09'), $this->getService('0341'));
	}


	public function createService0594(): PHPStan\Rules\PhpDoc\InvalidPhpDocTagValueRule
	{
		return new PHPStan\Rules\PhpDoc\InvalidPhpDocTagValueRule($this->getService('0670'), $this->getService('0673'));
	}


	public function createService0595(): PHPStan\Rules\PhpDoc\RequireExtendsDefinitionTraitRule
	{
		return new PHPStan\Rules\PhpDoc\RequireExtendsDefinitionTraitRule(
			$this->getService('reflectionProvider'),
			$this->getService('0340')
		);
	}


	public function createService0596(): PHPStan\Rules\PhpDoc\IncompatibleSelfOutTypeRule
	{
		return new PHPStan\Rules\PhpDoc\IncompatibleSelfOutTypeRule($this->getService('0343'), $this->getService('0350'));
	}


	public function createService0597(): PHPStan\Rules\PhpDoc\IncompatiblePropertyPhpDocTypeRule
	{
		return new PHPStan\Rules\PhpDoc\IncompatiblePropertyPhpDocTypeRule(
			$this->getService('0350'),
			$this->getService('0343'),
			$this->getService('0345')
		);
	}


	public function createService0598(): PHPStan\Rules\PhpDoc\MethodConditionalReturnTypeRule
	{
		return new PHPStan\Rules\PhpDoc\MethodConditionalReturnTypeRule($this->getService('0339'));
	}


	public function createService0599(): PHPStan\Rules\PhpDoc\InvalidPHPStanDocTagRule
	{
		return new PHPStan\Rules\PhpDoc\InvalidPHPStanDocTagRule($this->getService('0670'), $this->getService('0673'));
	}


	public function createService0600(): PHPStan\Rules\PhpDoc\MethodAssertRule
	{
		return new PHPStan\Rules\PhpDoc\MethodAssertRule($this->getService('0344'));
	}


	public function createService0601(): PHPStan\Rules\PhpDoc\FunctionConditionalReturnTypeRule
	{
		return new PHPStan\Rules\PhpDoc\FunctionConditionalReturnTypeRule($this->getService('0339'));
	}


	public function createService0602(): PHPStan\Rules\PhpDoc\SealedDefinitionTraitRule
	{
		return new PHPStan\Rules\PhpDoc\SealedDefinitionTraitRule($this->getService('reflectionProvider'));
	}


	public function createService0603(): PHPStan\Rules\PhpDoc\RequireImplementsDefinitionTraitRule
	{
		return new PHPStan\Rules\PhpDoc\RequireImplementsDefinitionTraitRule(
			$this->getService('reflectionProvider'),
			$this->getService('0295'),
			true,
			true
		);
	}


	public function createService0604(): PHPStan\Rules\PhpDoc\FunctionAssertRule
	{
		return new PHPStan\Rules\PhpDoc\FunctionAssertRule($this->getService('0344'));
	}


	public function createService0605(): PHPStan\Rules\PhpDoc\IncompatibleParamImmediatelyInvokedCallableRule
	{
		return new PHPStan\Rules\PhpDoc\IncompatibleParamImmediatelyInvokedCallableRule($this->getService('09'));
	}


	public function createService0606(): PHPStan\Rules\PhpDoc\VarTagChangedExpressionTypeRule
	{
		return new PHPStan\Rules\PhpDoc\VarTagChangedExpressionTypeRule($this->getService('0342'));
	}


	public function createService0607(): PHPStan\Rules\PhpDoc\SealedDefinitionClassRule
	{
		return new PHPStan\Rules\PhpDoc\SealedDefinitionClassRule($this->getService('0295'), true, true);
	}


	public function createService0608(): PHPStan\Rules\PhpDoc\IncompatiblePropertyHookPhpDocTypeRule
	{
		return new PHPStan\Rules\PhpDoc\IncompatiblePropertyHookPhpDocTypeRule($this->getService('09'), $this->getService('0341'));
	}


	public function createService0609(): PHPStan\Rules\PhpDoc\RequireExtendsDefinitionClassRule
	{
		return new PHPStan\Rules\PhpDoc\RequireExtendsDefinitionClassRule($this->getService('0340'));
	}


	public function createService0610(): PHPStan\Rules\Comparison\MatchExpressionRule
	{
		return new PHPStan\Rules\Comparison\MatchExpressionRule($this->getService('0346'), false);
	}


	public function createService0611(): PHPStan\Rules\Comparison\WhileLoopAlwaysTrueConditionRule
	{
		return new PHPStan\Rules\Comparison\WhileLoopAlwaysTrueConditionRule($this->getService('0346'), false, true);
	}


	public function createService0612(): PHPStan\Rules\Comparison\StrictComparisonOfDifferentTypesRule
	{
		return new PHPStan\Rules\Comparison\StrictComparisonOfDifferentTypesRule($this->getService('0242'), false, false, true);
	}


	public function createService0613(): PHPStan\Rules\Comparison\ImpossibleCheckTypeStaticMethodCallRule
	{
		return new PHPStan\Rules\Comparison\ImpossibleCheckTypeStaticMethodCallRule($this->getService('0347'), false, false, true);
	}


	public function createService0614(): PHPStan\Rules\Comparison\TernaryOperatorConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\TernaryOperatorConstantConditionRule($this->getService('0346'), false, true);
	}


	public function createService0615(): PHPStan\Rules\Comparison\NumberComparisonOperatorsConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\NumberComparisonOperatorsConstantConditionRule(false, true);
	}


	public function createService0616(): PHPStan\Rules\Comparison\ElseIfConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\ElseIfConstantConditionRule($this->getService('0346'), false, false, true);
	}


	public function createService0617(): PHPStan\Rules\Comparison\WhileLoopAlwaysFalseConditionRule
	{
		return new PHPStan\Rules\Comparison\WhileLoopAlwaysFalseConditionRule($this->getService('0346'), false, true);
	}


	public function createService0618(): PHPStan\Rules\Comparison\BooleanOrConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\BooleanOrConstantConditionRule($this->getService('0346'), false, false, true);
	}


	public function createService0619(): PHPStan\Rules\Comparison\BooleanNotConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\BooleanNotConstantConditionRule($this->getService('0346'), false, false, true);
	}


	public function createService0620(): PHPStan\Rules\Comparison\ConstantLooseComparisonRule
	{
		return new PHPStan\Rules\Comparison\ConstantLooseComparisonRule(false, false, true);
	}


	public function createService0621(): PHPStan\Rules\Comparison\UsageOfVoidMatchExpressionRule
	{
		return new PHPStan\Rules\Comparison\UsageOfVoidMatchExpressionRule;
	}


	public function createService0622(): PHPStan\Rules\Comparison\DoWhileLoopConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\DoWhileLoopConstantConditionRule($this->getService('0346'), false, true);
	}


	public function createService0623(): PHPStan\Rules\Comparison\BooleanAndConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\BooleanAndConstantConditionRule($this->getService('0346'), false, false, true);
	}


	public function createService0624(): PHPStan\Rules\Comparison\LogicalXorConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\LogicalXorConstantConditionRule($this->getService('0346'), false, false, true);
	}


	public function createService0625(): PHPStan\Rules\Comparison\IfConstantConditionRule
	{
		return new PHPStan\Rules\Comparison\IfConstantConditionRule($this->getService('0346'), false, true);
	}


	public function createService0626(): PHPStan\Rules\Comparison\ImpossibleCheckTypeMethodCallRule
	{
		return new PHPStan\Rules\Comparison\ImpossibleCheckTypeMethodCallRule($this->getService('0347'), false, false, true);
	}


	public function createService0627(): PHPStan\Rules\Comparison\ImpossibleCheckTypeFunctionCallRule
	{
		return new PHPStan\Rules\Comparison\ImpossibleCheckTypeFunctionCallRule($this->getService('0347'), false, false, true);
	}


	public function createService0628(): PHPStan\Rules\EnumCases\EnumCaseAttributesRule
	{
		return new PHPStan\Rules\EnumCases\EnumCaseAttributesRule($this->getService('0299'));
	}


	public function createService0629(): PHPStan\Rules\Generics\ClassAncestorsRule
	{
		return new PHPStan\Rules\Generics\ClassAncestorsRule($this->getService('0353'), $this->getService('0349'));
	}


	public function createService0630(): PHPStan\Rules\Generics\FunctionTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\FunctionTemplateTypeRule($this->getService('09'), $this->getService('0348'));
	}


	public function createService0631(): PHPStan\Rules\Generics\TraitTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\TraitTemplateTypeRule($this->getService('09'), $this->getService('0348'));
	}


	public function createService0632(): PHPStan\Rules\Generics\ClassTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\ClassTemplateTypeRule($this->getService('0348'));
	}


	public function createService0633(): PHPStan\Rules\Generics\UsedTraitsRule
	{
		return new PHPStan\Rules\Generics\UsedTraitsRule($this->getService('09'), $this->getService('0353'));
	}


	public function createService0634(): PHPStan\Rules\Generics\PropertyVarianceRule
	{
		return new PHPStan\Rules\Generics\PropertyVarianceRule($this->getService('0352'));
	}


	public function createService0635(): PHPStan\Rules\Generics\EnumAncestorsRule
	{
		return new PHPStan\Rules\Generics\EnumAncestorsRule($this->getService('0353'), $this->getService('0349'));
	}


	public function createService0636(): PHPStan\Rules\Generics\MethodTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\MethodTemplateTypeRule($this->getService('09'), $this->getService('0348'));
	}


	public function createService0637(): PHPStan\Rules\Generics\EnumTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\EnumTemplateTypeRule;
	}


	public function createService0638(): PHPStan\Rules\Generics\InterfaceAncestorsRule
	{
		return new PHPStan\Rules\Generics\InterfaceAncestorsRule($this->getService('0353'), $this->getService('0349'));
	}


	public function createService0639(): PHPStan\Rules\Generics\InterfaceTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\InterfaceTemplateTypeRule($this->getService('0348'));
	}


	public function createService0640(): PHPStan\Rules\Generics\MethodTagTemplateTypeRule
	{
		return new PHPStan\Rules\Generics\MethodTagTemplateTypeRule($this->getService('0351'));
	}


	public function createService0641(): PHPStan\Rules\Generics\MethodSignatureVarianceRule
	{
		return new PHPStan\Rules\Generics\MethodSignatureVarianceRule($this->getService('0352'));
	}


	public function createService0642(): PHPStan\Rules\Generics\MethodTagTemplateTypeTraitRule
	{
		return new PHPStan\Rules\Generics\MethodTagTemplateTypeTraitRule(
			$this->getService('0351'),
			$this->getService('reflectionProvider')
		);
	}


	public function createService0643(): PHPStan\Rules\Generics\FunctionSignatureVarianceRule
	{
		return new PHPStan\Rules\Generics\FunctionSignatureVarianceRule($this->getService('0352'));
	}


	public function createService0644(): PHPStan\Rules\Variables\DefinedVariableRule
	{
		return new PHPStan\Rules\Variables\DefinedVariableRule(true, true);
	}


	public function createService0645(): PHPStan\Rules\Variables\VariableCloningRule
	{
		return new PHPStan\Rules\Variables\VariableCloningRule($this->getService('0318'));
	}


	public function createService0646(): PHPStan\Rules\Variables\IssetRule
	{
		return new PHPStan\Rules\Variables\IssetRule($this->getService('0303'));
	}


	public function createService0647(): PHPStan\Rules\Variables\ParameterOutAssignedTypeRule
	{
		return new PHPStan\Rules\Variables\ParameterOutAssignedTypeRule($this->getService('0318'));
	}


	public function createService0648(): PHPStan\Rules\Variables\CompactVariablesRule
	{
		return new PHPStan\Rules\Variables\CompactVariablesRule(true);
	}


	public function createService0649(): PHPStan\Rules\Variables\EmptyRule
	{
		return new PHPStan\Rules\Variables\EmptyRule($this->getService('0303'));
	}


	public function createService0650(): PHPStan\Rules\Variables\NullCoalesceRule
	{
		return new PHPStan\Rules\Variables\NullCoalesceRule($this->getService('0303'));
	}


	public function createService0651(): PHPStan\Rules\Variables\UnsetRule
	{
		return new PHPStan\Rules\Variables\UnsetRule($this->getService('0312'), $this->getService('0282'));
	}


	public function createService0652(): PHPStan\Rules\Variables\ParameterOutExecutionEndTypeRule
	{
		return new PHPStan\Rules\Variables\ParameterOutExecutionEndTypeRule($this->getService('0318'));
	}


	public function createService0653(): PHPStan\Rules\Operators\InvalidUnaryOperationRule
	{
		return new PHPStan\Rules\Operators\InvalidUnaryOperationRule($this->getService('0318'));
	}


	public function createService0654(): PHPStan\Rules\Operators\InvalidIncDecOperationRule
	{
		return new PHPStan\Rules\Operators\InvalidIncDecOperationRule($this->getService('0318'));
	}


	public function createService0655(): PHPStan\Rules\Operators\InvalidBinaryOperationRule
	{
		return new PHPStan\Rules\Operators\InvalidBinaryOperationRule($this->getService('0227'), $this->getService('0318'));
	}


	public function createService0656(): PHPStan\Rules\Operators\InvalidComparisonOperationRule
	{
		return new PHPStan\Rules\Operators\InvalidComparisonOperationRule($this->getService('0318'), $this->getService('0218'), false);
	}


	public function createService0657(): PHPStan\Rules\Operators\InvalidAssignVarRule
	{
		return new PHPStan\Rules\Operators\InvalidAssignVarRule($this->getService('0298'));
	}


	public function createService0658(): PHPStan\Rules\Traits\TraitDeclarationCollector
	{
		return new PHPStan\Rules\Traits\TraitDeclarationCollector;
	}


	public function createService0659(): PHPStan\Rules\Traits\TraitUseCollector
	{
		return new PHPStan\Rules\Traits\TraitUseCollector;
	}


	public function createService0660(): PHPStan\Rules\DeadCode\PossiblyPureFuncCallCollector
	{
		return new PHPStan\Rules\DeadCode\PossiblyPureFuncCallCollector($this->getService('reflectionProvider'));
	}


	public function createService0661(): PHPStan\Rules\DeadCode\MethodWithoutImpurePointsCollector
	{
		return new PHPStan\Rules\DeadCode\MethodWithoutImpurePointsCollector;
	}


	public function createService0662(): PHPStan\Rules\DeadCode\PossiblyPureStaticCallCollector
	{
		return new PHPStan\Rules\DeadCode\PossiblyPureStaticCallCollector;
	}


	public function createService0663(): PHPStan\Rules\DeadCode\FunctionWithoutImpurePointsCollector
	{
		return new PHPStan\Rules\DeadCode\FunctionWithoutImpurePointsCollector;
	}


	public function createService0664(): PHPStan\Rules\DeadCode\PossiblyPureNewCollector
	{
		return new PHPStan\Rules\DeadCode\PossiblyPureNewCollector($this->getService('reflectionProvider'));
	}


	public function createService0665(): PHPStan\Rules\DeadCode\PossiblyPureMethodCallCollector
	{
		return new PHPStan\Rules\DeadCode\PossiblyPureMethodCallCollector;
	}


	public function createService0666(): PHPStan\Rules\DeadCode\ConstructorWithoutImpurePointsCollector
	{
		return new PHPStan\Rules\DeadCode\ConstructorWithoutImpurePointsCollector;
	}


	public function createService0667(): PhpParser\BuilderFactory
	{
		return new PhpParser\BuilderFactory;
	}


	public function createService0668(): PhpParser\NodeVisitor\NameResolver
	{
		return new PhpParser\NodeVisitor\NameResolver(options: ['preserveOriginalNames' => true]);
	}


	public function createService0669(): PHPStan\PhpDocParser\ParserConfig
	{
		return new PHPStan\PhpDocParser\ParserConfig(['lines' => true]);
	}


	public function createService0670(): PHPStan\PhpDocParser\Lexer\Lexer
	{
		return new PHPStan\PhpDocParser\Lexer\Lexer($this->getService('0669'));
	}


	public function createService0671(): PHPStan\PhpDocParser\Parser\TypeParser
	{
		return new PHPStan\PhpDocParser\Parser\TypeParser($this->getService('0669'), $this->getService('0672'));
	}


	public function createService0672(): PHPStan\PhpDocParser\Parser\ConstExprParser
	{
		return new PHPStan\PhpDocParser\Parser\ConstExprParser($this->getService('0669'));
	}


	public function createService0673(): PHPStan\PhpDocParser\Parser\PhpDocParser
	{
		return new PHPStan\PhpDocParser\Parser\PhpDocParser(
			$this->getService('0669'),
			$this->getService('0671'),
			$this->getService('0672')
		);
	}


	public function createService0674(): PHPStan\PhpDocParser\Printer\Printer
	{
		return new PHPStan\PhpDocParser\Printer\Printer;
	}


	public function createService0675(): PHPStan\BetterReflection\SourceLocator\SourceStubber\PhpStormStubsSourceStubber
	{
		return $this->getService('0187')->create();
	}


	public function createService0676(): PHPStan\BetterReflection\SourceLocator\SourceStubber\ReflectionSourceStubber
	{
		return $this->getService('0186')->create();
	}


	public function createService0677(): PHPStan\Dependency\ExportedNodeVisitor
	{
		return new PHPStan\Dependency\ExportedNodeVisitor($this->getService('0208'));
	}


	public function createService0678(): PHPStan\Reflection\BetterReflection\SourceLocator\CachingVisitor
	{
		return new PHPStan\Reflection\BetterReflection\SourceLocator\CachingVisitor;
	}


	public function createService0679(): PHPStan\Reflection\Php\PhpClassReflectionExtension
	{
		return new PHPStan\Reflection\Php\PhpClassReflectionExtension(
			$this->getService('0240'),
			$this->getService('0238'),
			$this->getService('0359'),
			$this->getService('0248'),
			$this->getService('0194'),
			$this->getService('0680'),
			$this->getService('0681'),
			$this->getService('0199'),
			$this->getService('defaultAnalysisParser'),
			$this->getService('stubPhpDocProvider'),
			$this->getService('0204'),
			$this->getService('09'),
			$this->getService('0203'),
			false
		);
	}


	public function createService0680(): PHPStan\Reflection\Annotations\AnnotationsMethodsClassReflectionExtension
	{
		return new PHPStan\Reflection\Annotations\AnnotationsMethodsClassReflectionExtension;
	}


	public function createService0681(): PHPStan\Reflection\Annotations\AnnotationsPropertiesClassReflectionExtension
	{
		return new PHPStan\Reflection\Annotations\AnnotationsPropertiesClassReflectionExtension;
	}


	public function createService0682(): PHPStan\Reflection\Php\UniversalObjectCratesClassReflectionExtension
	{
		return new PHPStan\Reflection\Php\UniversalObjectCratesClassReflectionExtension(
			$this->getService('reflectionProvider'),
			['stdClass'],
			$this->getService('0681')
		);
	}


	public function createService0683(): PHPStan\Reflection\Mixin\MixinMethodsClassReflectionExtension
	{
		return new PHPStan\Reflection\Mixin\MixinMethodsClassReflectionExtension([]);
	}


	public function createService0684(): PHPStan\Reflection\Mixin\MixinPropertiesClassReflectionExtension
	{
		return new PHPStan\Reflection\Mixin\MixinPropertiesClassReflectionExtension([]);
	}


	public function createService0685(): PHPStan\Reflection\Php\Soap\SoapClientMethodsClassReflectionExtension
	{
		return new PHPStan\Reflection\Php\Soap\SoapClientMethodsClassReflectionExtension;
	}


	public function createService0686(): PHPStan\Reflection\RequireExtension\RequireExtendsMethodsClassReflectionExtension
	{
		return new PHPStan\Reflection\RequireExtension\RequireExtendsMethodsClassReflectionExtension;
	}


	public function createService0687(): PHPStan\Reflection\RequireExtension\RequireExtendsPropertiesClassReflectionExtension
	{
		return new PHPStan\Reflection\RequireExtension\RequireExtendsPropertiesClassReflectionExtension;
	}


	public function createService0688(): PHPStan\Rules\Methods\MethodSignatureRule
	{
		return new PHPStan\Rules\Methods\MethodSignatureRule($this->getService('0679'), false, false);
	}


	public function createService0689(): PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension('ReflectionClass');
	}


	public function createService0690(): PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension('ReflectionClassConstant');
	}


	public function createService0691(): PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension('ReflectionFunctionAbstract');
	}


	public function createService0692(): PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension('ReflectionParameter');
	}


	public function createService0693(): PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension
	{
		return new PHPStan\Type\Php\ReflectionGetAttributesMethodReturnTypeExtension('ReflectionProperty');
	}


	public function createService0694(): PHPStan\Type\Php\DateTimeModifyReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeModifyReturnTypeExtension($this->getService('0282'), 'DateTime');
	}


	public function createService0695(): PHPStan\Type\Php\DateTimeModifyReturnTypeExtension
	{
		return new PHPStan\Type\Php\DateTimeModifyReturnTypeExtension($this->getService('0282'), 'DateTimeImmutable');
	}


	public function createService0696(): PHPStan\Reflection\PHPStan\NativeReflectionEnumReturnDynamicReturnTypeExtension
	{
		return new PHPStan\Reflection\PHPStan\NativeReflectionEnumReturnDynamicReturnTypeExtension(
			$this->getService('0282'),
			'PHPStan\Reflection\ClassReflection',
			'getNativeReflection'
		);
	}


	public function createService0697(): PHPStan\Reflection\PHPStan\NativeReflectionEnumReturnDynamicReturnTypeExtension
	{
		return new PHPStan\Reflection\PHPStan\NativeReflectionEnumReturnDynamicReturnTypeExtension(
			$this->getService('0282'),
			'PHPStan\Reflection\Php\BuiltinMethodReflection',
			'getDeclaringClass'
		);
	}


	public function createService0698(): PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumCaseDynamicReturnTypeExtension
	{
		return new PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumCaseDynamicReturnTypeExtension(
			$this->getService('0282'),
			'PHPStan\BetterReflection\Reflection\Adapter\ReflectionEnumBackedCase'
		);
	}


	public function createService0699(): PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumCaseDynamicReturnTypeExtension
	{
		return new PHPStan\Reflection\BetterReflection\Type\AdapterReflectionEnumCaseDynamicReturnTypeExtension(
			$this->getService('0282'),
			'PHPStan\BetterReflection\Reflection\Adapter\ReflectionEnumUnitCase'
		);
	}


	public function createService0700(): PHPStan\Rules\Exceptions\MissingCheckedExceptionInFunctionThrowsRule
	{
		return new PHPStan\Rules\Exceptions\MissingCheckedExceptionInFunctionThrowsRule($this->getService('0302'));
	}


	public function createService0701(): PHPStan\Rules\Exceptions\MissingCheckedExceptionInMethodThrowsRule
	{
		return new PHPStan\Rules\Exceptions\MissingCheckedExceptionInMethodThrowsRule($this->getService('0302'));
	}


	public function createService0702(): PHPStan\Rules\Exceptions\MissingCheckedExceptionInPropertyHookThrowsRule
	{
		return new PHPStan\Rules\Exceptions\MissingCheckedExceptionInPropertyHookThrowsRule($this->getService('0302'));
	}


	public function createService0703(): PHPStan\Rules\Properties\UninitializedPropertyRule
	{
		return new PHPStan\Rules\Properties\UninitializedPropertyRule($this->getService('0184'));
	}


	public function createService0704(): PHPStan\Rules\Classes\NewStaticInAbstractClassStaticMethodRule
	{
		return new PHPStan\Rules\Classes\NewStaticInAbstractClassStaticMethodRule;
	}


	public function createService0705(): PHPStan\Rules\InternalTag\RestrictedInternalClassConstantUsageExtension
	{
		return new PHPStan\Rules\InternalTag\RestrictedInternalClassConstantUsageExtension($this->getService('0319'));
	}


	public function createService0706(): PHPStan\Rules\InternalTag\RestrictedInternalClassNameUsageExtension
	{
		return new PHPStan\Rules\InternalTag\RestrictedInternalClassNameUsageExtension($this->getService('0319'));
	}


	public function createService0707(): PHPStan\Rules\InternalTag\RestrictedInternalFunctionUsageExtension
	{
		return new PHPStan\Rules\InternalTag\RestrictedInternalFunctionUsageExtension($this->getService('0319'));
	}


	public function createService0708(): PHPStan\Rules\InternalTag\RestrictedInternalPropertyUsageExtension
	{
		return new PHPStan\Rules\InternalTag\RestrictedInternalPropertyUsageExtension($this->getService('0319'));
	}


	public function createService0709(): PHPStan\Rules\InternalTag\RestrictedInternalMethodUsageExtension
	{
		return new PHPStan\Rules\InternalTag\RestrictedInternalMethodUsageExtension($this->getService('0319'));
	}


	public function createService0710(): PHPStan\Rules\Exceptions\TooWideFunctionThrowTypeRule
	{
		return new PHPStan\Rules\Exceptions\TooWideFunctionThrowTypeRule($this->getService('0301'));
	}


	public function createService0711(): PHPStan\Rules\Exceptions\TooWideMethodThrowTypeRule
	{
		return new PHPStan\Rules\Exceptions\TooWideMethodThrowTypeRule($this->getService('09'), $this->getService('0301'));
	}


	public function createService0712(): PHPStan\Rules\Exceptions\TooWidePropertyHookThrowTypeRule
	{
		return new PHPStan\Rules\Exceptions\TooWidePropertyHookThrowTypeRule($this->getService('09'), $this->getService('0301'));
	}


	public function createService0713(): PHPStan\Rules\Functions\ParameterCastableToNumberRule
	{
		return new PHPStan\Rules\Functions\ParameterCastableToNumberRule(
			$this->getService('reflectionProvider'),
			$this->getService('0297')
		);
	}


	public function createService0714(): PHPStan\Rules\Functions\PrintfParameterTypeRule
	{
		return new PHPStan\Rules\Functions\PrintfParameterTypeRule(
			$this->getService('0309'),
			$this->getService('reflectionProvider'),
			$this->getService('0318')
		);
	}


	public function createService0715(): PHPStan\Symfony\ConsoleApplicationResolver
	{
		return new PHPStan\Symfony\ConsoleApplicationResolver(null);
	}


	public function createService0716(): PHPStan\Symfony\ServiceMap
	{
		return $this->getService('symfony.serviceMapFactory')->create();
	}


	public function createService0717(): PHPStan\Symfony\ParameterMap
	{
		return $this->getService('symfony.parameterMapFactory')->create();
	}


	public function createService0718(): PHPStan\Symfony\MessageMap
	{
		return $this->getService('symfony.messageMapFactory')->create();
	}


	public function createService0719(): PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension(
			'Symfony\Component\DependencyInjection\ContainerInterface',
			true,
			$this->getService('0716'),
			$this->getService('0717')
		);
	}


	public function createService0720(): PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension(
			'Psr\Container\ContainerInterface',
			true,
			$this->getService('0716'),
			$this->getService('0717')
		);
	}


	public function createService0721(): PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension(
			'Symfony\Bundle\FrameworkBundle\Controller\Controller',
			true,
			$this->getService('0716'),
			$this->getService('0717')
		);
	}


	public function createService0722(): PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ServiceDynamicReturnTypeExtension(
			'Symfony\Bundle\FrameworkBundle\Controller\AbstractController',
			true,
			$this->getService('0716'),
			$this->getService('0717')
		);
	}


	public function createService0723(): PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension(
			'Symfony\Component\DependencyInjection\ContainerInterface',
			$this->getService('0226')
		);
	}


	public function createService0724(): PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension('Psr\Container\ContainerInterface', $this->getService('0226'));
	}


	public function createService0725(): PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension(
			'Symfony\Bundle\FrameworkBundle\Controller\Controller',
			$this->getService('0226')
		);
	}


	public function createService0726(): PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\ServiceTypeSpecifyingExtension(
			'Symfony\Bundle\FrameworkBundle\Controller\AbstractController',
			$this->getService('0226')
		);
	}


	public function createService0727(): PHPStan\Type\Symfony\RequestDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\RequestDynamicReturnTypeExtension;
	}


	public function createService0728(): PHPStan\Type\Symfony\RequestTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\RequestTypeSpecifyingExtension;
	}


	public function createService0729(): PHPStan\Type\Symfony\InputBagDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\InputBagDynamicReturnTypeExtension;
	}


	public function createService0730(): PHPStan\Type\Symfony\HeaderBagDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\HeaderBagDynamicReturnTypeExtension;
	}


	public function createService0731(): PHPStan\Type\Symfony\SerializerDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\SerializerDynamicReturnTypeExtension(
			'Symfony\Component\Serializer\SerializerInterface',
			'deserialize'
		);
	}


	public function createService0732(): PHPStan\Type\Symfony\SerializerDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\SerializerDynamicReturnTypeExtension(
			'Symfony\Component\Serializer\Normalizer\DenormalizerInterface',
			'denormalize'
		);
	}


	public function createService0733(): PHPStan\Type\Symfony\EnvelopeReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\EnvelopeReturnTypeExtension;
	}


	public function createService0734(): PHPStan\Type\Symfony\MessengerHandleTraitReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\MessengerHandleTraitReturnTypeExtension($this->getService('symfony.messageMapFactory'));
	}


	public function createService0735(): PHPStan\Type\Symfony\InputInterfaceGetArgumentDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\InputInterfaceGetArgumentDynamicReturnTypeExtension($this->getService('0715'));
	}


	public function createService0736(): PHPStan\Type\Symfony\ArgumentTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\ArgumentTypeSpecifyingExtension($this->getService('0226'));
	}


	public function createService0737(): PHPStan\Type\Symfony\InputInterfaceHasArgumentDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\InputInterfaceHasArgumentDynamicReturnTypeExtension($this->getService('0715'));
	}


	public function createService0738(): PHPStan\Type\Symfony\GetOptionTypeHelper
	{
		return new PHPStan\Type\Symfony\GetOptionTypeHelper;
	}


	public function createService0739(): PHPStan\Type\Symfony\InputInterfaceGetOptionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\InputInterfaceGetOptionDynamicReturnTypeExtension(
			$this->getService('0715'),
			$this->getService('0738')
		);
	}


	public function createService0740(): PHPStan\Type\Symfony\InputInterfaceGetOptionsDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\InputInterfaceGetOptionsDynamicReturnTypeExtension(
			$this->getService('0715'),
			$this->getService('0738')
		);
	}


	public function createService0741(): PHPStan\Type\Symfony\OptionTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\OptionTypeSpecifyingExtension($this->getService('0226'));
	}


	public function createService0742(): PHPStan\Type\Symfony\InputInterfaceHasOptionDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\InputInterfaceHasOptionDynamicReturnTypeExtension($this->getService('0715'));
	}


	public function createService0743(): PHPStan\Type\Symfony\Config\ArrayNodeDefinitionPrototypeDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\ArrayNodeDefinitionPrototypeDynamicReturnTypeExtension;
	}


	public function createService0744(): PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension(
			'Symfony\Component\Config\Definition\Builder\ExprBuilder',
			['end']
		);
	}


	public function createService0745(): PHPStan\Type\Symfony\Config\PassParentObjectDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\PassParentObjectDynamicReturnTypeExtension(
			'Symfony\Component\Config\Definition\Builder\NodeBuilder',
			['arrayNode', 'scalarNode', 'booleanNode', 'integerNode', 'floatNode', 'enumNode', 'variableNode']
		);
	}


	public function createService0746(): PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension(
			'Symfony\Component\Config\Definition\Builder\NodeBuilder',
			['end']
		);
	}


	public function createService0747(): PHPStan\Type\Symfony\Config\PassParentObjectDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\PassParentObjectDynamicReturnTypeExtension(
			'Symfony\Component\Config\Definition\Builder\NodeDefinition',
			['children', 'validate', 'beforeNormalization']
		);
	}


	public function createService0748(): PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\ReturnParentDynamicReturnTypeExtension(
			'Symfony\Component\Config\Definition\Builder\NodeDefinition',
			['end']
		);
	}


	public function createService0749(): PHPStan\Type\Symfony\Config\TreeBuilderDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\TreeBuilderDynamicReturnTypeExtension;
	}


	public function createService0750(): PHPStan\Type\Symfony\Config\TreeBuilderGetRootNodeDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Config\TreeBuilderGetRootNodeDynamicReturnTypeExtension;
	}


	public function createService0751(): PHPStan\Type\Symfony\KernelInterfaceDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\KernelInterfaceDynamicReturnTypeExtension;
	}


	public function createService0752(): PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension(
			'Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface',
			'get',
			'has',
			true,
			$this->getService('0717'),
			$this->getService('0254')
		);
	}


	public function createService0753(): PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension(
			'Symfony\Component\DependencyInjection\ContainerInterface',
			'getParameter',
			'hasParameter',
			true,
			$this->getService('0717'),
			$this->getService('0254')
		);
	}


	public function createService0754(): PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension(
			'Symfony\Bundle\FrameworkBundle\Controller\AbstractController',
			'getParameter',
			null,
			true,
			$this->getService('0717'),
			$this->getService('0254')
		);
	}


	public function createService0755(): PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ParameterDynamicReturnTypeExtension(
			'Symfony\Bundle\FrameworkBundle\Controller\Controller',
			'getParameter',
			null,
			true,
			$this->getService('0717'),
			$this->getService('0254')
		);
	}


	public function createService0756(): PHPStan\Symfony\InputBagStubFilesExtension
	{
		return new PHPStan\Symfony\InputBagStubFilesExtension($this->getService('betterReflectionReflector'));
	}


	public function createService0757(): PHPStan\Symfony\SymfonyDiagnoseExtension
	{
		return new PHPStan\Symfony\SymfonyDiagnoseExtension($this->getService('0715'));
	}


	public function createService0758(): PHPStan\Type\Symfony\Form\FormInterfaceDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\Form\FormInterfaceDynamicReturnTypeExtension;
	}


	public function createService0759(): PHPStan\Type\Symfony\CommandGetHelperDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\CommandGetHelperDynamicReturnTypeExtension($this->getService('0715'));
	}


	public function createService0760(): PHPStan\Type\Symfony\ResponseHeaderBagDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ResponseHeaderBagDynamicReturnTypeExtension;
	}


	public function createService0761(): PHPStan\Type\Symfony\InputBagTypeSpecifyingExtension
	{
		return new PHPStan\Type\Symfony\InputBagTypeSpecifyingExtension;
	}


	public function createService0762(): PHPStan\Symfony\RequiredAutowiringExtension
	{
		return new PHPStan\Symfony\RequiredAutowiringExtension($this->getService('09'));
	}


	public function createService0763(): PHPStan\Type\Symfony\CacheInterfaceGetDynamicReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\CacheInterfaceGetDynamicReturnTypeExtension;
	}


	public function createService0764(): PHPStan\Type\Symfony\ExtensionGetConfigurationReturnTypeExtension
	{
		return new PHPStan\Type\Symfony\ExtensionGetConfigurationReturnTypeExtension($this->getService('reflectionProvider'));
	}


	public function createService0765(): PHPStan\Symfony\SymfonyContainerResultCacheMetaExtension
	{
		return new PHPStan\Symfony\SymfonyContainerResultCacheMetaExtension($this->getService('0717'), $this->getService('0716'));
	}


	public function createServiceBetterReflectionProvider(): PHPStan\Reflection\BetterReflection\BetterReflectionProvider
	{
		return new PHPStan\Reflection\BetterReflection\BetterReflectionProvider(
			$this->getService('0204'),
			$this->getService('0183'),
			$this->getService('0222'),
			$this->getService('betterReflectionReflector'),
			$this->getService('09'),
			$this->getService('0248'),
			$this->getService('0194'),
			$this->getService('0282'),
			$this->getService('0195'),
			$this->getService('stubPhpDocProvider'),
			$this->getService('0358'),
			$this->getService('relativePathHelper'),
			$this->getService('0225'),
			$this->getService('0211'),
			$this->getService('0675'),
			$this->getService('0199'),
			$this->getService('0203'),
			['stdClass']
		);
	}


	public function createServiceBetterReflectionReflector(): PHPStan\Reflection\BetterReflection\Reflector\MemoizingReflector
	{
		return new PHPStan\Reflection\BetterReflection\Reflector\MemoizingReflector($this->getService('originalBetterReflectionReflector'));
	}


	public function createServiceBetterReflectionSourceLocator(): PHPStan\BetterReflection\SourceLocator\Type\SourceLocator
	{
		return $this->getService('0193')->create();
	}


	public function createServiceCacheStorage(): PHPStan\Cache\FileCacheStorage
	{
		return new PHPStan\Cache\FileCacheStorage('/app/var/.phpstan-cache/cache/PHPStan');
	}


	public function createServiceContainer(): Container_be215ac20a
	{
		return $this;
	}


	public function createServiceCurrentPhpVersionLexer(): PhpParser\Lexer
	{
		return $this->getService('0276')->create();
	}


	public function createServiceCurrentPhpVersionPhpParser(): PhpParser\ParserAbstract
	{
		return $this->getService('currentPhpVersionPhpParserFactory')->create();
	}


	public function createServiceCurrentPhpVersionPhpParserFactory(): PHPStan\Parser\PhpParserFactory
	{
		return new PHPStan\Parser\PhpParserFactory($this->getService('currentPhpVersionLexer'), $this->getService('0282'));
	}


	public function createServiceCurrentPhpVersionRichParser(): PHPStan\Parser\RichParser
	{
		return new PHPStan\Parser\RichParser(
			$this->getService('currentPhpVersionPhpParser'),
			$this->getService('0668'),
			$this->getService('0223'),
			$this->getService('0234')
		);
	}


	public function createServiceCurrentPhpVersionSimpleDirectParser(): PHPStan\Parser\SimpleParser
	{
		return new PHPStan\Parser\SimpleParser(
			$this->getService('currentPhpVersionPhpParser'),
			$this->getService('0668'),
			$this->getService('0257'),
			$this->getService('0278')
		);
	}


	public function createServiceCurrentPhpVersionSimpleParser(): PHPStan\Parser\CleaningParser
	{
		return new PHPStan\Parser\CleaningParser($this->getService('currentPhpVersionSimpleDirectParser'), $this->getService('0282'));
	}


	public function createServiceDefaultAnalysisParser(): PHPStan\Parser\CachedParser
	{
		return new PHPStan\Parser\CachedParser($this->getService('pathRoutingParser'), 256);
	}


	public function createServiceErrorFormatter__checkstyle(): PHPStan\Command\ErrorFormatter\CheckstyleErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\CheckstyleErrorFormatter($this->getService('simpleRelativePathHelper'));
	}


	public function createServiceErrorFormatter__github(): PHPStan\Command\ErrorFormatter\GithubErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\GithubErrorFormatter($this->getService('simpleRelativePathHelper'));
	}


	public function createServiceErrorFormatter__gitlab(): PHPStan\Command\ErrorFormatter\GitlabErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\GitlabErrorFormatter($this->getService('simpleRelativePathHelper'));
	}


	public function createServiceErrorFormatter__json(): PHPStan\Command\ErrorFormatter\JsonErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\JsonErrorFormatter(false);
	}


	public function createServiceErrorFormatter__junit(): PHPStan\Command\ErrorFormatter\JunitErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\JunitErrorFormatter($this->getService('simpleRelativePathHelper'));
	}


	public function createServiceErrorFormatter__prettyJson(): PHPStan\Command\ErrorFormatter\JsonErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\JsonErrorFormatter(true);
	}


	public function createServiceErrorFormatter__raw(): PHPStan\Command\ErrorFormatter\RawErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\RawErrorFormatter;
	}


	public function createServiceErrorFormatter__table(): PHPStan\Command\ErrorFormatter\TableErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\TableErrorFormatter(
			$this->getService('relativePathHelper'),
			$this->getService('simpleRelativePathHelper'),
			$this->getService('01'),
			true,
			null,
			null
		);
	}


	public function createServiceErrorFormatter__teamcity(): PHPStan\Command\ErrorFormatter\TeamcityErrorFormatter
	{
		return new PHPStan\Command\ErrorFormatter\TeamcityErrorFormatter($this->getService('simpleRelativePathHelper'));
	}


	public function createServiceExceptionTypeResolver(): PHPStan\Rules\Exceptions\ExceptionTypeResolver
	{
		return $this->getService('0300');
	}


	public function createServiceFileExcluderAnalyse(): PHPStan\File\FileExcluder
	{
		return $this->getService('0210')->createAnalyseFileExcluder();
	}


	public function createServiceFileExcluderScan(): PHPStan\File\FileExcluder
	{
		return $this->getService('0210')->createScanFileExcluder();
	}


	public function createServiceFileFinderAnalyse(): PHPStan\File\FileFinder
	{
		return new PHPStan\File\FileFinder($this->getService('fileExcluderAnalyse'), $this->getService('0211'), ['php']);
	}


	public function createServiceFileFinderScan(): PHPStan\File\FileFinder
	{
		return new PHPStan\File\FileFinder($this->getService('fileExcluderScan'), $this->getService('0211'), ['php']);
	}


	public function createServiceFreshStubParser(): PHPStan\Parser\StubParser
	{
		return new PHPStan\Parser\StubParser($this->getService('php8PhpParser'), $this->getService('0668'));
	}


	public function createServiceNodeScopeResolverReflector(): PHPStan\Reflection\BetterReflection\Reflector\MemoizingReflector
	{
		return $this->getService('betterReflectionReflector');
	}


	public function createServiceOriginalBetterReflectionReflector(): PHPStan\BetterReflection\Reflector\DefaultReflector
	{
		return new PHPStan\BetterReflection\Reflector\DefaultReflector($this->getService('betterReflectionSourceLocator'));
	}


	public function createServiceParentDirectoryRelativePathHelper(): PHPStan\File\ParentDirectoryRelativePathHelper
	{
		return new PHPStan\File\ParentDirectoryRelativePathHelper('/app');
	}


	public function createServicePathRoutingParser(): PHPStan\Parser\PathRoutingParser
	{
		return new PHPStan\Parser\PathRoutingParser(
			$this->getService('0211'),
			$this->getService('currentPhpVersionRichParser'),
			$this->getService('currentPhpVersionSimpleParser'),
			$this->getService('php8Parser'),
			$this->getParameter('singleReflectionFile')
		);
	}


	public function createServicePhp8Lexer(): PhpParser\Lexer\Emulative
	{
		return $this->getService('0276')->createEmulative();
	}


	public function createServicePhp8Parser(): PHPStan\Parser\SimpleParser
	{
		return new PHPStan\Parser\SimpleParser(
			$this->getService('php8PhpParser'),
			$this->getService('0668'),
			$this->getService('0257'),
			$this->getService('0278')
		);
	}


	public function createServicePhp8PhpParser(): PhpParser\Parser\Php8
	{
		return new PhpParser\Parser\Php8($this->getService('php8Lexer'));
	}


	public function createServicePhpParserDecorator(): PHPStan\Parser\PhpParserDecorator
	{
		return new PHPStan\Parser\PhpParserDecorator($this->getService('defaultAnalysisParser'));
	}


	public function createServicePhpstanDiagnoseExtension(): PHPStan\Diagnose\PHPStanDiagnoseExtension
	{
		return new PHPStan\Diagnose\PHPStanDiagnoseExtension(
			$this->getService('0282'),
			null,
			$this->getService('0211'),
			['/app'],
			[
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/parametersSchema.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level6.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level5.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level4.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level3.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level2.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level1.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level0.neon',
				'/app/phpstan.neon.dist',
				'/app/vendor/phpstan/phpstan-symfony/extension.neon',
				'/app/vendor/phpstan/phpstan-symfony/rules.neon',
			],
			$this->getService('0279')
		);
	}


	public function createServiceReflectionProvider(): PHPStan\Reflection\ReflectionProvider
	{
		return $this->getService('reflectionProviderFactory')->create();
	}


	public function createServiceReflectionProviderFactory(): PHPStan\Reflection\ReflectionProvider\ReflectionProviderFactory
	{
		return new PHPStan\Reflection\ReflectionProvider\ReflectionProviderFactory($this->getService('betterReflectionProvider'));
	}


	public function createServiceRegistry(): PHPStan\Rules\LazyRegistry
	{
		return new PHPStan\Rules\LazyRegistry($this->getService('0223'));
	}


	public function createServiceRelativePathHelper(): PHPStan\File\FuzzyRelativePathHelper
	{
		return new PHPStan\File\FuzzyRelativePathHelper(
			$this->getService('parentDirectoryRelativePathHelper'),
			'/app',
			$this->getParameter('analysedPaths')
		);
	}


	public function createServiceRules__0(): PHPStan\Rules\Symfony\ContainerInterfacePrivateServiceRule
	{
		return new PHPStan\Rules\Symfony\ContainerInterfacePrivateServiceRule($this->getService('0716'));
	}


	public function createServiceRules__1(): PHPStan\Rules\Symfony\ContainerInterfaceUnknownServiceRule
	{
		return new PHPStan\Rules\Symfony\ContainerInterfaceUnknownServiceRule($this->getService('0716'), $this->getService('0226'));
	}


	public function createServiceRules__2(): PHPStan\Rules\Symfony\UndefinedArgumentRule
	{
		return new PHPStan\Rules\Symfony\UndefinedArgumentRule($this->getService('0715'), $this->getService('0226'));
	}


	public function createServiceRules__3(): PHPStan\Rules\Symfony\InvalidArgumentDefaultValueRule
	{
		return new PHPStan\Rules\Symfony\InvalidArgumentDefaultValueRule;
	}


	public function createServiceRules__4(): PHPStan\Rules\Symfony\UndefinedOptionRule
	{
		return new PHPStan\Rules\Symfony\UndefinedOptionRule($this->getService('0715'), $this->getService('0226'));
	}


	public function createServiceRules__5(): PHPStan\Rules\Symfony\InvalidOptionDefaultValueRule
	{
		return new PHPStan\Rules\Symfony\InvalidOptionDefaultValueRule;
	}


	public function createServiceSimpleRelativePathHelper(): PHPStan\File\SimpleRelativePathHelper
	{
		return new PHPStan\File\SimpleRelativePathHelper('/app');
	}


	public function createServiceStubFileTypeMapper(): PHPStan\Type\FileTypeMapper
	{
		return new PHPStan\Type\FileTypeMapper(
			$this->getService('0204'),
			$this->getService('stubParser'),
			$this->getService('0255'),
			$this->getService('0253'),
			$this->getService('0225'),
			$this->getService('0211')
		);
	}


	public function createServiceStubParser(): PHPStan\Parser\CachedParser
	{
		return new PHPStan\Parser\CachedParser($this->getService('freshStubParser'), 256);
	}


	public function createServiceStubPhpDocProvider(): PHPStan\PhpDoc\StubPhpDocProvider
	{
		return new PHPStan\PhpDoc\StubPhpDocProvider(
			$this->getService('stubParser'),
			$this->getService('stubFileTypeMapper'),
			$this->getService('0243')
		);
	}


	public function createServiceSymfony__messageMapFactory(): PHPStan\Symfony\MessageMapFactory
	{
		return new PHPStan\Symfony\MessageMapFactory($this->getService('0716'), $this->getService('reflectionProvider'));
	}


	public function createServiceSymfony__parameterMapFactory(): PHPStan\Symfony\ParameterMapFactory
	{
		return new PHPStan\Symfony\XmlParameterMapFactory(null);
	}


	public function createServiceSymfony__serviceMapFactory(): PHPStan\Symfony\ServiceMapFactory
	{
		return new PHPStan\Symfony\XmlServiceMapFactory(null);
	}


	public function createServiceTypeSpecifier(): PHPStan\Analyser\TypeSpecifier
	{
		return $this->getService('typeSpecifierFactory')->create();
	}


	public function createServiceTypeSpecifierFactory(): PHPStan\Analyser\TypeSpecifierFactory
	{
		return new PHPStan\Analyser\TypeSpecifierFactory($this->getService('0223'));
	}


	public function initialize(): void
	{
	}


	protected function getStaticParameters(): array
	{
		return [
			'bootstrapFiles' => [
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionUnionType.php',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionAttribute.php',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/Attribute85.php',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/runtime/ReflectionIntersectionType.php',
			],
			'excludePaths' => ['analyseAndScan' => ['/app/vendor', '/app/var'], 'analyse' => []],
			'level' => 6,
			'paths' => ['/app/config', '/app/src', '/app/tests'],
			'exceptions' => [
				'implicitThrows' => true,
				'reportUncheckedExceptionDeadCatch' => true,
				'uncheckedExceptionRegexes' => [],
				'uncheckedExceptionClasses' => ['Symfony\Component\Console\Exception\InvalidArgumentException'],
				'checkedExceptionRegexes' => [],
				'checkedExceptionClasses' => [],
				'check' => ['missingCheckedExceptionInThrows' => false, 'tooWideThrowType' => true],
			],
			'featureToggles' => [
				'bleedingEdge' => false,
				'checkNonStringableDynamicAccess' => false,
				'checkParameterCastableToNumberFunctions' => false,
				'skipCheckGenericClasses' => ['DOMNamedNodeMap'],
				'stricterFunctionMap' => false,
				'reportPreciseLineForUnusedFunctionParameter' => false,
				'checkPrintfParameterTypes' => false,
				'internalTag' => false,
				'newStaticInAbstractClassStaticMethod' => false,
				'checkExtensionsForComparisonOperators' => false,
				'reportTooWideBool' => false,
				'rawMessageInBaseline' => false,
			],
			'fileExtensions' => ['php'],
			'checkAdvancedIsset' => true,
			'reportAlwaysTrueInLastCondition' => false,
			'checkClassCaseSensitivity' => true,
			'checkExplicitMixed' => false,
			'checkImplicitMixed' => false,
			'checkFunctionArgumentTypes' => true,
			'checkFunctionNameCase' => false,
			'checkInternalClassCaseSensitivity' => false,
			'checkMissingCallableSignature' => false,
			'checkMissingVarTagTypehint' => true,
			'checkArgumentsPassedByReference' => true,
			'checkMaybeUndefinedVariables' => true,
			'checkNullables' => false,
			'checkThisOnly' => false,
			'checkUnionTypes' => false,
			'checkBenevolentUnionTypes' => false,
			'checkExplicitMixedMissingReturn' => false,
			'checkPhpDocMissingReturn' => true,
			'checkPhpDocMethodSignatures' => true,
			'checkExtraArguments' => true,
			'checkMissingTypehints' => true,
			'checkTooWideParameterOutInProtectedAndPublicMethods' => false,
			'checkTooWideReturnTypesInProtectedAndPublicMethods' => false,
			'checkUninitializedProperties' => false,
			'checkDynamicProperties' => false,
			'strictRulesInstalled' => false,
			'deprecationRulesInstalled' => false,
			'inferPrivatePropertyTypeFromConstructor' => false,
			'reportMaybes' => false,
			'reportMaybesInMethodSignatures' => false,
			'reportMaybesInPropertyPhpDocTypes' => false,
			'reportStaticMethodSignatures' => false,
			'reportWrongPhpDocTypeInVarTag' => false,
			'reportAnyTypeWideningInVarTag' => false,
			'reportPossiblyNonexistentGeneralArrayOffset' => false,
			'reportPossiblyNonexistentConstantArrayOffset' => false,
			'checkMissingOverrideMethodAttribute' => false,
			'mixinExcludeClasses' => [],
			'scanFiles' => [],
			'scanDirectories' => [],
			'parallel' => [
				'jobSize' => 20,
				'processTimeout' => 600.0,
				'maximumNumberOfProcesses' => 32,
				'minimumNumberOfJobsPerProcess' => 2,
				'buffer' => 134217728,
			],
			'phpVersion' => null,
			'polluteScopeWithLoopInitialAssignments' => true,
			'polluteScopeWithAlwaysIterableForeach' => true,
			'polluteScopeWithBlock' => true,
			'propertyAlwaysWrittenTags' => [],
			'propertyAlwaysReadTags' => [],
			'additionalConstructors' => [],
			'treatPhpDocTypesAsCertain' => false,
			'usePathConstantsAsConstantString' => false,
			'rememberPossiblyImpureFunctionValues' => true,
			'tips' => ['discoveringSymbols' => true, 'treatPhpDocTypesAsCertain' => true],
			'tipsOfTheDay' => true,
			'reportMagicMethods' => true,
			'reportMagicProperties' => true,
			'ignoreErrors' => [],
			'internalErrorsCountLimit' => 50,
			'cache' => ['nodesByStringCountMax' => 256],
			'reportUnmatchedIgnoredErrors' => true,
			'typeAliases' => [],
			'universalObjectCratesClasses' => ['stdClass'],
			'stubFiles' => [
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionAttribute.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionClassConstant.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionFunctionAbstract.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionMethod.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionParameter.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ReflectionProperty.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/iterable.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ArrayObject.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/WeakReference.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ext-ds.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ImagickPixel.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/PDOStatement.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/date.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/ibm_db2.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/mysqli.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/zip.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/dom.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/spl.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/SplObjectStorage.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/Exception.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/arrayFunctions.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/core.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/typeCheckingFunctions.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/Countable.stub',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/stubs/file.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Psr/Cache/CacheException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Psr/Cache/CacheItemInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Psr/Cache/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Bundle/FrameworkBundle/Controller/AbstractController.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Bundle/SecurityBundle/DependencyInjection/Security/Factory/AuthenticatorFactoryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Bundle/SecurityBundle/DependencyInjection/Security/Factory/FirewallListenerFactoryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Command.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Exception/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Exception/LogicException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Helper/HelperInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Console/Output/OutputInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/DependencyInjection/ContainerBuilder.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/DependencyInjection/Extension/ExtensionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/EventDispatcher/EventDispatcherInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/EventDispatcher/EventSubscriberInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/EventDispatcher/GenericEvent.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/AbstractType.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/ChoiceList/Loader/ChoiceLoaderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/Exception/RuntimeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/Exception/TransformationFailedException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/DataTransformerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormBuilderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormConfigBuilderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormConfigInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormFactoryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormTypeExtensionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormTypeInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Form/FormView.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/Cookie.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/HeaderBag.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/ParameterBag.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/HttpFoundation/Session.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Messenger/StampInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Messenger/Envelope.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/OptionsResolver/Exception/InvalidOptionsException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/OptionsResolver/Options.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Process/Exception/LogicException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Process/Process.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/AccessException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/RuntimeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/Exception/UnexpectedTypeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/PropertyAccessor.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/PropertyAccessorInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/PropertyAccess/PropertyPathInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Acl/Model/AclInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Acl/Model/EntryInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Core/Authentication/Token/TokenInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Core/Authorization/Voter/Voter.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Security/Core/Authorization/Voter/VoterInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Encoder/ContextAwareDecoderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Encoder/DecoderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Encoder/EncoderInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/BadMethodCallException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/CircularReferenceException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/ExceptionInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/ExtraAttributesException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/InvalidArgumentException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/LogicException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/RuntimeException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Exception/UnexpectedValueException.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/ContextAwareDenormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/ContextAwareNormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/DenormalizableInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/DenormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/NormalizableInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Serializer/Normalizer/NormalizerInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/Constraint.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/Constraints/Composite.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/Constraints/Compound.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/ConstraintViolationInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Component/Validator/ConstraintViolationListInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Cache/CacheInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Cache/CallbackInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Cache/ItemInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Symfony/Contracts/Service/ServiceSubscriberInterface.stub',
				'/app/vendor/phpstan/phpstan-symfony/stubs/Twig/Node/Node.stub',
			],
			'earlyTerminatingMethodCalls' => [],
			'earlyTerminatingFunctionCalls' => [],
			'resultCachePath' => '/app/var/.phpstan-cache/resultCache.php',
			'resultCacheSkipIfOlderThanDays' => 7,
			'resultCacheChecksProjectExtensionFilesDependencies' => false,
			'dynamicConstantNames' => [
				'ICONV_IMPL',
				'LIBXML_VERSION',
				'LIBXML_DOTTED_VERSION',
				'Memcached::HAVE_ENCODING',
				'Memcached::HAVE_IGBINARY',
				'Memcached::HAVE_JSON',
				'Memcached::HAVE_MSGPACK',
				'Memcached::HAVE_SASL',
				'Memcached::HAVE_SESSION',
				'PHP_VERSION',
				'PHP_MAJOR_VERSION',
				'PHP_MINOR_VERSION',
				'PHP_RELEASE_VERSION',
				'PHP_VERSION_ID',
				'PHP_EXTRA_VERSION',
				'PHP_WINDOWS_VERSION_MAJOR',
				'PHP_WINDOWS_VERSION_MINOR',
				'PHP_WINDOWS_VERSION_BUILD',
				'PHP_ZTS',
				'PHP_DEBUG',
				'PHP_MAXPATHLEN',
				'PHP_OS',
				'PHP_OS_FAMILY',
				'PHP_SAPI',
				'PHP_EOL',
				'PHP_INT_MAX',
				'PHP_INT_MIN',
				'PHP_INT_SIZE',
				'PHP_FLOAT_DIG',
				'PHP_FLOAT_EPSILON',
				'PHP_FLOAT_MIN',
				'PHP_FLOAT_MAX',
				'DEFAULT_INCLUDE_PATH',
				'PEAR_INSTALL_DIR',
				'PEAR_EXTENSION_DIR',
				'PHP_EXTENSION_DIR',
				'PHP_PREFIX',
				'PHP_BINDIR',
				'PHP_BINARY',
				'PHP_MANDIR',
				'PHP_LIBDIR',
				'PHP_DATADIR',
				'PHP_SYSCONFDIR',
				'PHP_LOCALSTATEDIR',
				'PHP_CONFIG_FILE_PATH',
				'PHP_CONFIG_FILE_SCAN_DIR',
				'PHP_SHLIB_SUFFIX',
				'PHP_FD_SETSIZE',
				'OPENSSL_VERSION_NUMBER',
				'ZEND_DEBUG_BUILD',
				'ZEND_THREAD_SAFE',
				'E_ALL',
				'Symfony\Component\HttpKernel\Kernel::VERSION_ID',
			],
			'customRulesetUsed' => false,
			'editorUrl' => null,
			'editorUrlTitle' => null,
			'errorFormat' => null,
			'sourceLocatorPlaygroundMode' => false,
			'__validate' => true,
			'parametersNotInvalidatingCache' => [
				['parameters', 'editorUrl'],
				['parameters', 'editorUrlTitle'],
				['parameters', 'errorFormat'],
				['parameters', 'ignoreErrors'],
				['parameters', 'reportUnmatchedIgnoredErrors'],
				['parameters', 'tipsOfTheDay'],
				['parameters', 'parallel'],
				['parameters', 'internalErrorsCountLimit'],
				['parameters', 'cache'],
				['parameters', 'memoryLimitFile'],
				['parameters', 'pro'],
				'parametersSchema',
			],
			'symfony' => ['containerXmlPath' => null, 'constantHassers' => true, 'consoleApplicationLoader' => null],
			'tmpDir' => '/app/var/.phpstan-cache',
			'debugMode' => true,
			'productionMode' => false,
			'tempDir' => '/app/var/.phpstan-cache',
			'rootDir' => '/app/vendor/phpstan/phpstan',
			'currentWorkingDirectory' => '/app',
			'cliArgumentsVariablesRegistered' => true,
			'additionalConfigFiles' => [
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level6.neon',
				'/app/phpstan.neon.dist',
			],
			'allConfigFiles' => [
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/parametersSchema.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level6.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level5.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level4.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level3.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level2.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level1.neon',
				'phar:///app/vendor/phpstan/phpstan/phpstan.phar/conf/config.level0.neon',
				'/app/phpstan.neon.dist',
				'/app/vendor/phpstan/phpstan-symfony/extension.neon',
				'/app/vendor/phpstan/phpstan-symfony/rules.neon',
			],
			'composerAutoloaderProjectPaths' => ['/app'],
			'generateBaselineFile' => null,
			'usedLevel' => '6',
			'cliAutoloadFile' => null,
			'env' => [
				'HOSTNAME' => '13c907342f8a',
				'PHP_INI_DIR' => '/usr/local/etc/php',
				'SHLVL' => '3',
				'HOME' => '/root',
				'OLDPWD' => '/app',
				'PHP_LDFLAGS' => '-Wl,-O1 -pie',
				'PHP_CFLAGS' => '-fstack-protector-strong -fpic -fpie -O2 -D_LARGEFILE_SOURCE -D_FILE_OFFSET_BITS=64',
				'PHP_VERSION' => '8.4.12',
				'GPG_KEYS' => 'AFD8691FDAEDF03BDF6E460563F15A9B715376CA 9D7F99A0CB8F05C8A6958D6256A97AF7600A39A6 0616E93D95AF471243E26761770426E17EBBB3DD',
				'SHELL_VERBOSITY' => '0',
				'COMPOSER_ALLOW_SUPERUSER' => '1',
				'PHP_ASC_URL' => 'https://www.php.net/distributions/php-8.4.12.tar.xz.asc',
				'PHP_CPPFLAGS' => '-fstack-protector-strong -fpic -fpie -O2 -D_LARGEFILE_SOURCE -D_FILE_OFFSET_BITS=64',
				'_' => './vendor/bin/phpstan',
				'PHP_URL' => 'https://www.php.net/distributions/php-8.4.12.tar.xz',
				'TERM' => 'xterm',
				'COLUMNS' => '161',
				'PATH' => '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin',
				'PWD' => '/app',
				'PHPIZE_DEPS' => "autoconf \t\tdpkg-dev dpkg \t\tfile \t\tg++ \t\tgcc \t\tlibc-dev \t\tmake \t\tpkgconf \t\tre2c",
				'PHP_SHA256' => 'c1b7978cbb5054eed6c749bde4444afc16a3f2268101fb70a7d5d9b1083b12ad',
				'LINES' => '34',
			],
		];
	}


	protected function getDynamicParameter($key)
	{
		switch (true) {
			case $key === 'singleReflectionFile': return null;
			case $key === 'singleReflectionInsteadOfFile': return null;
			case $key === 'analysedPaths': return null;
			case $key === 'analysedPathsFromConfig': return null;
			case $key === 'sysGetTempDir': return sys_get_temp_dir();
			case $key === 'pro': return [
			'dnsServers' => ['1.1.1.2'],
			'tmpDir' => ($this->getParameter('sysGetTempDir')) . '/phpstan-fixer',
		];
			default: return parent::getDynamicParameter($key);
		};
	}


	public function getParameters(): array
	{
		array_map(function ($key) { $this->getParameter($key); }, [
			'singleReflectionFile',
			'singleReflectionInsteadOfFile',
			'analysedPaths',
			'analysedPathsFromConfig',
			'sysGetTempDir',
			'pro',
		]);
		return parent::getParameters();
	}
}
