<?php
require 'db_connect.php';

$msg_submit='';
$msg_del='';
$msg_purge='';
$msg_upd='';


if (isset($_POST['submit_scene'])){
    $char_name=$_POST['character_name'];
    $expr=$_POST['expression'];
    $dial=$_POST['dialogue'];

    // write template using placeholders ?
    $insert_query="insert into script_prompts (character_name,expression,dialogue) values(?,?,?)";

    // prepare statements on the server
    $stmt=mysqli_prepare($conn,$insert_query);

    if($stmt){
        // bind the data to ?:
        mysqli_stmt_bind_param($stmt,'sss',$char_name,$expr,$dial);
        
        // execute the query
        if(mysqli_stmt_execute($stmt)){
            $msg_submit="<p style='color: green; font-weight:bold;'>".htmlspecialchars($char_name)."'s scene added successfully</p>";
        }
        else{
            $msg_submit="<p style='color:red; font-weight:bold;'>Failed adding scene".mysqli_error($conn)."</p>";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['purge_character'])){
    $search_name=$_POST['search_name'];
    $del_query="delete from script_prompts where character_name=?";
    $stmt=mysqli_prepare($conn,$del_query);

    if ($stmt){
        mysqli_stmt_bind_param($stmt,'s',$search_name);

        if (mysqli_stmt_execute($stmt)){
            $msg_purge="<p style='color:green; font-weight:bold';>".htmlspecialchars($search_name)."'s scene deleted</p>";
        }
        else{
            $msg_purge="<p style='color:red; font-weight:bold;>Failed deleting".mysqli_error($conn)."</p>";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['delete_scene'])){
    $id=$_POST['scene_id'];
    $del_query="delete from script_prompts where id=?";
    $stmt=mysqli_prepare($conn,$del_query);

    if($stmt){
        mysqli_stmt_bind_param($stmt,'i',$id);
        if (mysqli_stmt_execute($stmt)){
            $msg_del="<p style='color: green; font-weight:bold;'>scene deleted successfully</p>";
        }
        else{
            $msg_del="<p style='color:red; font-weight:bold;'>Failed deleting scene".mysqli_error($conn)."</p>";
        }
        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['update'])){
    $id_selected=$_POST['selected_id'];
    $upd_name=$_POST['update_name'];
    $upd_dial=$_POST['update_dialogue'];

    if ($id_selected==''){
        echo "<p style='color:yellow;font-weight:bold'>Select id first</p>";
    }
    elseif(($upd_name!='' || $upd_dial!='')&&($id_selected!='')){
        if($upd_name==''){
            $query_upd="update script_prompts set dialogue=? where id=?";
            $stmt=mysqli_prepare($conn,$query_upd);

            if ($stmt){
                mysqli_stmt_bind_param($stmt,'si',$upd_dial,$id_selected);
            }
        }
        elseif($upd_dial==''){
            $query_upd="update script_prompts set character_name=? where id=?";
            $stmt=mysqli_prepare($conn,$query_upd);
            if ($stmt){
                mysqli_stmt_bind_param($stmt,'si',$upd_name,$id_selected);
            }
        }
        else{
            $query_upd="update script_prompts set character_name=?, dialogue=? where id=?";
            $stmt=mysqli_prepare($conn,$query_upd);
            if ($stmt){
                mysqli_stmt_bind_param($stmt,'ssi',$upd_name,$upd_dial,$id_selected);
            }
        }
        if (mysqli_stmt_execute($stmt)){
            $msg_upd="<p style='color: green; font-weight:bold;'>updated for ".htmlspecialchars($id_selected)."</p>";
        }
        else{
            $msg_upd="<p style='color:red; font-weight:bold;'>Failed updation".mysqli_error($conn)."</p>";
        }
        mysqli_stmt_close($stmt);
    }
    else{
        $msg_upd="<p style='color:yellow;font-weight:bold'>Fill any one</p>";
    }
}

if (isset($_POST['search_scene'])){
    $search_name=$_POST['search_name'];
    $view_query="select * from script_prompts where character_name=? order by id desc";
    $stmt=mysqli_prepare($conn,$view_query);
    if ($stmt){
        mysqli_stmt_bind_param($stmt,'s',$search_name);
        mysqli_stmt_execute($stmt);
        $result=mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
    }
}
else{
    $view_query="select * from script_prompts order by id desc";
    $result=mysqli_query($conn,$view_query);
}

?>

<html>
    <head>
        <title>The Director's Purge</title>
        <style>
            .insert-pannel {
                background-color: #7cfa33;
                color: #141313;
                padding: 20px;
                margin-bottom: 20px;
                border: 1px solid #ccc;
                border-radius: 8px;
                font-family: sans-serif;
            }
            .view-pannel {
                background-color: #09f9c1;
                color: #030000;
                padding: 20px;
                margin-bottom: 20px;
                border: 1px solid #ccc;
                border-radius: 8px;
                font-family: sans-serif;
            }
            .update-pannel {
                background-color: #a7fc09;
                color: #030000;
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
            .scene-card{
                background-color: darkgrey;
                color: black;
                padding: 10px;
            }
            .purge-button{
                background-color: #fd0c0c;
                color: #ffffff;
            }
        </style>
    </head>
    <body>
        <div class='insert-pannel'>
            <h2>Add data</h2>
            <form method=POST action=''>
                <p>
                    <label>Character Name?</label></br>
                    <input type='text' name='character_name' placeholder='eg: Kael' required>
                </p>
                <p>
                    <label>Expression??</label></br>
                    <input type='text' name='expression' placeholder='eg: Sad/Mad/Jolly' required>
                </p>
                <p>
                    <label>Dialogue?</label></br>
                    <textarea name='dialogue' rows=6 cols=5 placeholder="eg: what's up dude" required></textarea>
                </p>
                <button type='submit' name='submit_scene'>Add scene</button> 
            </form>
        </div>
        <?php echo $msg_submit; ?>
        <hr>
        <div class='view-pannel'>
            <h2>Search box</h2>
            <form method=POST action=''>
                <p>
                    <label>Character Name?</label>
                    <input type='text' name='search_name' placeholder='eg: Kael' required>
                </p>
                <p>
                    <button type='submit' name='search_scene'>Show scene</button>
                    <button class='purge-button' type='submit' name='purge_character'>Purge Character</button>
                </p>
            </form>
        </div>
        <?php echo $msg_purge; ?>
        <hr>
        <div class='update-pannel'>
            <h2>Update Here</h2>
            <form method=POST action=''>
                <p>
                    <?php

                    $id_query="select id from script_prompts";
                    $id_collection=mysqli_query($conn,$id_query);
                    $len=mysqli_num_rows($id_collection);
                    if($len>0){
                        echo "<select name='selected_id'>";
                        echo "<option value=''>Choose an option--</option>";
                        while ($row=mysqli_fetch_assoc($id_collection)){
                            $id=$row['id'];
                            echo "<option value='".$id."'>".$id."</option>";
                        }
                        echo "</select>";
                    }
                    ?>
                </p>
                <p>
                    <label>New name?</label><br>
                    <input type='text' name='update_name' placeholder='eg: Kael'>
                </p>
                <p>
                    <label>New dialogue:</label><br>
                    <textarea name='update_dialogue' rows='6' cols='4' placeholder='enter new dialogue'></textarea>
                </p>
                <button type='submit' name='update'>update</button>
            </form>
        </div>
        <?php echo $msg_upd; ?>
        <div>
            <?php
                $len=mysqli_num_rows($result);
                if ($len>0){
                    while($row= mysqli_fetch_assoc($result)){
                        echo '<div class="scene-card">';
                        echo "<h2>Card</h2>";
                        echo '<p><strong>ID: </strong> '.$row['id'].'</p>';
                        echo '<p><strong>Character: </strong> '.$row['character_name'].'</p>';
                        echo '<p><strong>Action: </strong> '.$row['expression'].'</p>';
                        echo '<p><strong>Scipt: </strong> '.$row['dialogue'].'</p>';

                        echo "<form method='POST' action='' style='margin-top: 10px;'>";
                        echo "<input type='hidden' name='scene_id' value='".$row['id']."'>";
                        echo "<button type='submit' name='delete_scene' style='background-color:red; padding: 5px 10px;'>Delete Scene</button>";
                        echo '</form>';

                        echo '</div>';
                    }
                }
                echo $msg_del;
            ?>
        </div>
    </body>
</html>