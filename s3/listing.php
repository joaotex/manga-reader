<?php

require_once './connection.php';

$objects = $s3->getIterator('ListObjects', ['Bucket' => $config['bucket'], 'Prefix' => 'uploads-azeez/']
 );
 ?>

<html>
 <head>
 <title>Listing Bucket data</title>
 <style>
 table, th, td {
 border: 1px solid black;
 border-collapse: collapse;
 }

</style>
 <script type="text/javascript" src="js/jquery.js"></script>
 <script>
 function ConfirmDelete(key)
 {
 var x = confirm("Are you sure you want to delete?");
 if (x) {
 $.ajax({
 url: 'upload.php',
 type: "POST",
 data: {'key': key},
 success: function(response) {
 console.log(response);
 window.location.reload();

},
 error: function(jqXHR, textStatus, errorThrown) {
 console.log(textStatus, errorThrown);
 }

});
 // event.preventDefault();
 } else
 return false;
 }

</script>
 </head>
 <body>
 <table >
 <thead>
 <tr>
 <td>File Name</td>
 <td>Download Link</td>
 <td>Delete</td>
 </tr>
 </thead>
 <tbody>
 <?php foreach ($objects as $object): ?>
 <tr>
 <td><?php echo $object['Key']; ?></td>
 <td><a href="<?php echo $s3->getObjectUrl(BUCKET, $object['Key']); ?>" download="<?php echo $object['Key']; ?>">Download</a></td>
 <td><a href="" name="delete" onclick='ConfirmDelete("<?php echo $object['Key']; ?>")'>Delete</a></td>
 </tr>
 <?php endforeach; ?>
 </tbody>

</table>
 </body>
 </html>
