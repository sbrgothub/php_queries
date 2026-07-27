<!-- Exercise 1 -->
<!-- <?php
$cameraAngle='Close-up shot';
echo $cameraAngle
?> -->
<!-- ***************Exercise 2****************** -->
<!-- <?php
$mainCharacter='Kael';
$timeOfDay='Midnight';
?> -->
<!-- <html>
    <head><title>exercise2</title></head>
    <body>
        <h1><?php echo $timeOfDay?></h1>
        <h2><?php echo $mainCharacter?></h2>
    </body>
    </html> -->

<!-- ******************Exercise 3******************** -->
<!-- <?php
$weather='heavy rain';
$lighting='dim blue';
echo '<html><head></head><body><p>The scene features '.$weather.' and '.$lighting.' lighting</p></body></html>'
?> -->

<!-- ********************Exercise 4**************** -->
<!-- <?php
$dialogue='We are out of time!';
$expression='Panic';
echo '<html><head><title>exercise 2</title></head><body><p><strong>['.$expression.']</strong> "'.$dialogue.'"</p></body></html>'
?> -->

<!-- ************Logic exercise**************** -->
<!-- <?php
$timeOfDay="Nigh";
if($timeOfDay=="Nigh"){
    echo "Scene is lit bit neon streetlights.";
}
else{
    echo "Scene is brightly lit by the sun.";
}
?> -->

<!-- ************logic exercise*************** -->
<!-- <?php
$camera='Wide Shot';
if($camera=='Wide Shot'){
    echo '<em>Establis the entire warehouse environment</em>';
}
else{
    echo "<em>Focus tightly on the subject's face</em>.";
}
?> -->

<!-- *****************difficult level********** -->
<!-- <?php
$emotion='Whisper';
$dialogue='They are watching us.';

if($emotion=='Whisper'){
    echo '<html><head><title>difficult</title></head><body><em>'.$dialogue.'</em></body></html>';
}
else{
    echo '<html><head><title>difficult</title></head><body><strong>'.$dialogue.'</strong></body></html>';
}
?> -->

<!-- *****************Arrays************************ -->
<!-- <?php
$lighingStyles= ['Cinematic','Volumetric','Neon','Cyberpunk'];

echo $lighingStyles[0];
echo $lighingStyles[2];
?> -->

<!-- *******************Array exercise easy************ -->
<!-- <?php
$cameraAngles=['Drone shot','Duthc Angle','Over-the shoulder'];
echo $cameraAngles[1];
?> -->

<!-- ***************Array Difficult*********** -->
<!-- <?php
$promptKeywords=['Abandoned warehouse', 'Kael', 'Cyberpunk aesthetic', 'High contrast'];
echo '<html><head><title>Diffulty</title></head><body><em>Setting:</em> '.$promptKeywords[0].' |<em> Subject:</em> '.$promptKeywords[1].' |<em> Style:</em> '.$promptKeywords[2].'</body></html>';
?> -->

<!-- *************Looping **********-->
<!-- <?php
$lighingStyles= ['Cinematic','Volumetric','Neon','Cyberpunk'];
foreach($lighingStyles as $i){
    echo 'lighting parameter added: '.$i.'<br>'; 
}
?> -->

<!-- Exercise looping easy level****************** -->
<!-- <?php
$characters=['Kael','Cipher','Jax'];
echo '<html><head><title>easy</title></head><body>';
foreach($characters as $i){
    echo '<em>Loading character model: ['.$i.']</em><br>';
}
echo '</body></html>'
?> -->

<!-- Exercise looping difficulty********************* -->
<!-- <?php
$action=['Walks in', 'Looks around', 'Hacks terminal'];
echo '<ul>';
foreach($action as $i){
    echo '<li>'.$i.'</li>';
}
echo '</ul>';
?> -->

<!-- ************Ai prompt exercise************* -->
<!-- <?php
$shotList = ['Wide Shot', 'Drone Pan', 'Close Up', 'Tracking Shot', 'Close Up'];
echo '<html><head><title>Ai prompt</title><style>.highlight{color: cyan;font-weight: strong}.standard{color: grey;}body{background-color: black;}</style></head><body>';
foreach($shotList as $i){
    if($i=='Close Up'){
        echo '<p class="highlight">'.$i.'</p>';
    }
    else{
        echo '<p class="standard">'.$i.'</p>';
    }
}
echo '</body></html>'
?> -->

<!-- solution 2: -->

<!-- <html>
    <head>
        <title>Ai prompt</title>
        <style>
        .highlight{
            color: cyan;
            font-weight: bold;
        }
        .standard{
            color: grey;
        }
        body{
            background-color: black;
            }
            </style>
            </head>
            <body>
                <?php
                $shotList = ['Wide Shot', 'Drone Pan', 'Close Up', 'Tracking Shot', 'Close Up'];
                foreach($shotList as $i){
                    if($i=='Close Up'){
                        echo '<p class="highlight">'.$i.'</p>';
                        }
                    else{
                        echo '<p class="standard">'.$i.'</p>';
                        }
                        }
                ?>
                </body>
                </html> -->

<!-- ***************************functions**************** -->
<!-- <?php
function calculateFrame($seconds){
    $frames=$seconds*24;
    echo '<p>A '.$seconds.' second video needs '.$frames.' frames</p>';
}
calculateFrame(5);
?> -->

<!--********************exercise***********************-->
<!-- <?php
$clipDurations=[10,15,30];
function costfinder($duration){
    $cost=$duration*2;
    echo '<li>Rendering ['.$duration.'] seconds will cost $['.$cost.']</li>';
}
echo '<ul>';
foreach($clipDurations as $i){
    costfinder($i);
}
echo '</ul>'
?> -->
<!-- *********************Dictioanary****************** -->
<!-- <?php
$user=['name' => 'Cipher','role'=>'Hacker'];
echo $user['name'].'<br>';
foreach($user as $key=>$value){
    echo $key.'<br>';
}
?> -->
<!-- ***********dictionary exercise*************** -->
 <!-- <html>
    <head>
        <title>'Status finder'</title>
        <style>
            body{
                background-color: black;
            }
            .success{
                color: green;
            }
            .warning{
                color: yellow;
            }
            .error{
                color: red;
            }
            </style>
            </head>
            <body>
                <?php
                $databaseResults = [
                    ["scene" => "Neon Market", "status" => "Rendered"],
                    ["scene" => "Cyber Alley", "status" => "Rendering"],
                    ["scene" => "Rooftop Chase", "status" => "Failed"]
                ];
                foreach($databaseResults as $i){
                    if($i['status']=='Rendered'){
                        echo '<p class="success"><strong>'.$i['scene'].'</strong>: '.$i['status'].'</p>';
                    }
                    elseif($i['status']=='Rendering'){
                        echo '<p class="warning"><strong>'.$i['scene'].'</strong>: '.$i['status'].'</p>';
                    }
                    else{
                        echo '<p class="error"><strong>'.$i['scene'].'</strong>: '.$i['status'].'</p>';
                    }
                }
                ?>
                </body>
                </html> -->

<!-- **********************************MYSQl <-> python **************-->
<!-- <?php
$server= 'localhost:3307';
$username= 'root';
$password='';
$database='practice';

$conn=mysqli_connect($server,$username,$password,$database);

if(!$conn){
    die("connection failed".mysqli_connnect_error());
}
else{
    echo 'successful';
    }

?> -->

<!-- mysql queries -->
<!-- <?php
// $server='localhost:3307';
// $username='root';
// $password='';
// $database='practice';

// $conn=mysqli_connect($server,$username,$password,$database);

// $sql="insert into script_prompts (character_name,expression,dialogue) values('Kalel','Smirking confidently','You think this firewall can stop me?')";

// if(mysqli_query($conn,$sql)){
//     echo 'New scene prompt successfully added to the database';
// }
// else{
//     echo 'error'.mysqli_error($conn);
// }
?> -->

<!-- *******************select * and display in php****************** -->
<!-- <?php
$server='localhost:3307';
$username='root';
$password='';
$database='practice';

$conn=mysqli_connect($server,$username,$password,$database);

$sql='select * from  script_prompts';
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
    while($row= mysqli_fetch_assoc($result)){
        echo '<p><strong>Character:</strong>'.$row['character_name'].'</p>';
        echo '<p><strong>Action:</strong>'.$row['expression'].'</p>';
        echo '<p><strong>Dialogue:</strong>'.$row['dialogue'].'</p>';
        echo '<hr>'; 
    }
}
else{
    echo 'Have 0 number of rows';
}
?> -->

<!-- ************************Exercise******************* -->
<!-- <html>
    <head>
        <title>Dashboard Challange</title>
        <style>
            .scene-card{
                background-color: darkgrey;
                color: black;
                padding: 10px;
            }
            </style>
            </head>
            <body>
                <?php
                $conn=mysqli_connect('localhost:3307','root','','practice');
                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }
                $sql='select * from script_prompts';
                $result=mysqli_query($conn,$sql);
                $len=mysqli_num_rows($result);


                if($len>0){
                    while($row= mysqli_fetch_assoc($result)){
                        echo '<div class="scene-card">';
                        echo '<p><strong>Character: </strong> '.$row['character_name'].'</p>';
                        echo '<p><strong>Action: </strong> '.$row['expression'].'</p>';
                        echo '<p><strong>Scipt: </strong> '.$row['dialogue'].'</p>';
                        echo '</div>';
                    }
                }
                else{
                    echo 'Doesnt have data';
                }
                // foreach(mysqli_fetch_assoc($result) as $row){
                //     echo $row['character_name'];
                // };
                ?>
                </body>
                </html> -->

<!-- ****************Updating user by user interface************************** -->

<html>
    <head>
        <title>'UI'</title>
        <style>
            .control-panel {
                background-color: #f4f4f4;
                color: #333;
                padding: 20px;
                margin-bottom: 20px;
                border: 1px solid #ccc;
                border-radius: 8px;
                font-family: sans-serif;
            }
            input[type="text"], textarea {
                width: 100%;
                max-width: 400px;
                padding: 8px;
                margin-top: 5px;
            }
            button {
                padding: 10px 15px;
                background-color: #28a745;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }
            button:hover {
                background-color: #218838;
            }

        </style>
    </head>
    <body>
        <div class='control-panel'>
            <h2>Director's Input Panel</h2>
            <form method=POST action=''>
                <p>
                    <label>Character Name:</label><br>
                    <input type='text' name='character_name' placeholder='eg: Kanel' required>
                </p>
                <p>
                    <label>Expression:</label><br>
                    <input type='text' name='expression' placeholder='eg: Smirking confidently' required>
                </p>
                <p>
                    <label>Dialogue:</label><br>
                    <textarea name='dialogue' rows='4' cols='40' placeholder='Enter what charater said...' required></textarea>
                </p>
                <button type='submit' name='submit_scene'>Add Scene to server</button>
            </form>
        </div>
        <?php
        $conn=mysqli_connect('localhost:3307','root','','practice');

        if (isset($_POST['submit_scene'])){
            $char_name=mysqli_real_escape_string($conn,$_POST['character_name']);
            $expr=mysqli_real_escape_string($conn,$_POST['expression']);
            $dial=mysqli_real_escape_string($conn,$_POST['dialogue']);

            $insert_query="insert into script_prompts (character_name,expression,dialogue) values('$char_name','$expr','$dial')";

            if(mysqli_query($conn,$insert_query)){
                echo "<p style='color:green; font-weight: bold;'>New scene added successfully</p>";
            }
            else{
                echo '<p style="color:red;">Error saving scene'.mysqli_error($conn).'</p>';
            }
        }
        $sql="select * from script_prompts order by id desc";
        $result=mysqli_query($conn,$sql);
        $len=mysqli_num_rows($result);

        if($len>0){
            while($row=mysqli_fetch_assoc($result)){
                echo '<p><strong>Character: </strong> '.$row['character_name'].'</p>';
                echo '<p><strong>Action: </strong> '.$row['expression'].'</p>';
                echo '<p><strong>Scipt: </strong> '.$row['dialogue'].'</p>';
            }
        }
        else{
            echo '<p>doestn have data</p>';
        }        
        ?>
    </body>
</html>

<!-- *************************Delete Logic***************************************** -->
 