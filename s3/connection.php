<?php

use Aws\S3\S3Client;

require_once '../vendor/autoload.php';

require_once './config.php';

$config =[  'key' => KEY, 
            'secret' => SECRET, 
            'bucket' => BUCKET,
            'region' => REGION,
            'version' => VERSION
        ];

$s3 = Aws\S3\S3Client::factory($config);


?>