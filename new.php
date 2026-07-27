<html>
    <head>
        <title>del_insert_select</title>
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
        </style>
    </head>
    <body>
        <div class='insert-pannel'>
            <form method=POST action=''>
                <p>
                    <label>Character Name?</label><br>
                    <input type='text' name='character_name' placeholder='eg: Kael' required>
                </p>
                <p>
                    <label>Expression?</label><br>
                    <input type='text' name='expression' placeholder='eg: Sad/Mad/in romantic..' required>
                </p>
                <p>
                    <label>Dialogue?</label><br>
                    <textarea name='dialogue' rows='4' cols='3' placeholder='Enter what character said' required></textarea>
                </p>
                <button type='submit' name='submit_scene'>Add scene to server</button>
            </form>
        </div>
        <hr>
        <div class='view-pannel'>
            <form method=POST action=''>
                <p>
                    <label>Character Name?</label><br>
                    <input type='text' name='search_name' placeholder='eg: Kael' required>
                </p>
                <button type='submit' name='search_scene'>Search scene</button>
            </form>
        </div>
        <hr>

        <?php
        $conn=mysqli_connect('localhost:3307','root','','practice');
        if (!$conn){
            die ('connection failed. '.mysqli_connect_error());
        }

        if (isset($_POST['submit_scene'])){
            $char_name=mysqli_real_escape_string($conn,$_POST['character_name']);
            $exp=mysqli_real_escape_string($conn,$_POST['expression']);
            $dial=mysqli_real_escape_string($conn,$_POST['dialogue']);
            $insert_query="insert into script_prompts (character_name,expression,dialogue) values('$char_name','$exp','$dial')";

            if (mysqli_query($conn,$insert_query)){
                echo "<p style='color: green; font-weight:bold;'>".$char_name."'s scene added successfully</p>";
            }
            else{
                echo "<p style='color:red; font-weight:bold;'>Failed adding scene".mysqli_error($conn)."</p>";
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

        $view_query="select * from script_prompts order by id desc";

        if(isset($_POST['search_scene'])){
            $search_name=mysqli_real_escape_string($conn,$_POST['search_name']);
            $view_query="select * from script_prompts where character_name='$search_name'";
        }

        $result=mysqli_query($conn,$view_query);
        $len=mysqli_num_rows($result);

        if ($len>0){
            while ($row=mysqli_fetch_assoc($result)){
                echo '<div class="scene-card">';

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
        else{
            echo "<p style='color:red;'> Table empty</p>";
            }

        ?>
    </body>
</html>