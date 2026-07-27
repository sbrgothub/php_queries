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
                    <textarea name='dialogue' rows=6 cols=5 placeholder='eg: what's up dude' required></textarea>
                </p>
                <button type='submit' name='submit_scene'>Add scene</button>
            </form>
        </div>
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
        <hr>

        <?php

        $conn=mysqli_connect('localhost:3307','root','','practice');
        if (!$conn){
            die('connection failed'.mysqli_connect_error());
        }

        $view_query="select * from script_prompts order by id desc";
        
        if (isset($_POST['submit_scene'])){
            $char_name=mysqli_real_escape_string($conn,$_POST['character_name']);
            $expr=mysqli_real_escape_string($conn,$_POST['expression']);
            $dial=mysqli_real_escape_string($conn,$_POST['dialogue']);
            $insert_query="insert into script_prompts (character_name,expression,dialogue) values('$char_name','$expr','$dial')";

            if (mysqli_query($conn,$insert_query)){
                echo "<p style='color: green; font-weight:bold;'>".$char_name."'s scene added successfully</p>";
            }
            else{
                echo "<p style='color:red; font-weight:bold;'>Failed adding scene".mysqli_error($conn)."</p>";
            }
        }

        if (isset($_POST['search_scene'])){
            $search_name=mysqli_real_escape_string($conn,$_POST['search_name']);
            $view_query="select * from script_prompts where character_name='$search_name' order by id desc";
        }

        if (isset($_POST['purge_character'])){
            $search_name=mysqli_real_escape_string($conn,$_POST['search_name']);
            $del_query="delete from script_prompts where character_name='$search_name'";
            if (mysqli_query($conn,$del_query)){
                echo "<p style='color:green; font-weight:bold';>".$search_name."'s scene deleted</p>";
            }
            else{
                echo "<p style='color:red; font-weight:bold;>Failed deleting".mysqli_error($conn)."</p>";
            }
        }

        if (isset($_POST['delete_scene'])){
            $id=mysqli_real_escape_string($conn,$_POST['scene_id']);
            $del_query="delete from script_prompts where id=$id";

            if (mysqli_query($conn,$del_query)){
                echo "<p style='color: green; font-weight:bold;'>scene deleted successfully</p>";}
            else{
                echo "<p style='color:red; font-weight:bold;'>Failed deleting scene".mysqli_error($conn)."</p>";
                }
        }

        $result=mysqli_query($conn,$view_query);
        $len=mysqli_num_rows($result);
        
        if ($len>0){
            while($row= mysqli_fetch_assoc($result)){
                echo '<div class="scene-card">';
                echo "<h2>Card</h2>";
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
        ?>
    </body>
</html>