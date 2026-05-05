<?php 
    //predefined var's
    echo"Doc path: ";
    echo $_SERVER["DOCUMENT_ROOT"]; //root path of the document;
    echo "<br>";
    echo"Server: ";
    echo $_SERVER["SERVER_NAME"]; //server name

    echo $_GET["name"]; //gets submitted info from page to page !!!; needs to have /?name=something in the web adress; not useful for personal data
    echo $_POST[""];//passed data without displaying them in the web adress
    echo "<br>";
    echo $_FILES[""]; // gets different info about uploded files by user; ex. if file's too big
    echo $_COOKIE[""]; // info about embeded small files due to opening the website
    $_SESSION["username"] = "Name";
    echo $_SESSION["username"]; //can get info used only inside one session; or if session is set to something it can get same variables every time
    echo $_ENV[""]; //used for specific environment of data, ex. if data is super important
    ?>