<?php
include 'home.php';
if (!isset($_GET['page'])){
    include 'body.php';

} elseif(isset($_GET['page'])){
        include $_GET['page'].'.php';
}

elseif(isset($_GET['page']))  {
    include $_GET['page'].'.php';
    
} elseif(isset($_GET['page']))  {
    include $_GET['page'].'.php';
    
} 

include 'footer.php';

?>





 