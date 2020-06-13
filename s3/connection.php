<?php

use Aws\S3\S3Client;

require_once '../vendor/autoload.php';

require_once './config.php';

new S3Client ([]);

class connection { 
    public function __construct()
    {
       $config =  $this->bucketName = $_SERVER['AWS_BUCKET_NAME'];
        $this->s3 = new S3Client([
            'version' => 'latest',
            'region'  => 'us-east-1',
            'credentials' => [
                'key' => $_SERVER['AWS_ACCESS_KEY_ID'],
                'secret' => $_SERVER['AWS_SECRET_ACCESS_KEY']
            ]
        ]);
    }
}



?>