<?php ?>

<html>

    <head>

        <title>Upload Data</title>

        <script type="text/javascript" src="js/jquery.js"></script>

    </head>

    <body>

        <h3>Upload the files</h3>

        <form name="upload" action="./upload.php" method="post" enctype="multipart/form-data">

            <input type="file" name="uploaduser" id="uploaduser" />

            <input type="submit" name="submit" value="upload"/>

        </form>

        <h3>List of items uploaded</h3>

<?php include_once 'listing.php'; ?>

</body>

</html>