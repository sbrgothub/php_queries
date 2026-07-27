 <html>
    <head>
        <title>Scene search</title>
        <style>
            .insert_pannel {
                background-color: #7cfa33;
                color: #333;
                padding: 20px;
                margin-bottom: 20px;
                border: 1px solid #ccc;
                border-radius: 8px;
                font-family: sans-serif;
            }
            .search_pannel {
                background-color: #03ffc4;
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
        <div class='insert_pannel'>
            <h2>Insert To Database</h2>
            <form method=POST action=''>
                <p>
                    <label>Character Name</label><br>
                    <input type='text' name='character_name' placeholder='eg: Kannel' required>
                </p>
                <p>
                    <label>Expression/Action</label><br>
                    <input type='text' name='expression' placeholder='eg: in Temper mood' required>
                </p>
                <p>
                    <label>Dialogue</label><br>
                    <textarea name='dialogue' rows='4' cols='3' placeholder='Enter what character said' required></textarea>
                </p>
                <button type='submit' name='submit_scene'>Add scene to server</button>
            </form>            
        </div>
        <hr>
        <div class='search_pannel'>
            <h3>Scene Search Page</h3>
            <form method=POST action=''>
                <p>
                    <label>Character Name</label><br>
                    <input type='text' name='search_name' placeholder='eg: Kanel' required>
                </p>
                <button type='submit' name='search_character'>Search scene</button>
            </form>
        </div>

        <?php
        $conn=mysqli_connect('localhost:3307','root','','practice');
        if (!$conn){
            die('connection failed'.mysqli_connect_error());
        }

        if (isset($_POST['submit_scene'])){
            $char_name=mysqli_real_escape_string($conn,$_POST['character_name']);
            $expr=mysqli_real_escape_string($conn,$_POST['expression']);
            $dial=mysqli_real_escape_string($conn,$_POST['dialogue']);
            $query="insert into script_prompts (character_name,expression,dialogue) values('$char_name','$expr','$dial')";

            if(mysqli_query($conn,$query)){
                echo "<p style='color:green; font-weight: bold;'>".$char_name." scene added successfully</p>";
            }
            else{
                echo "<p style='color:red; font-weight: bold;'>Failed adding scene".mysqli_error($conn)."</p>";
            }
        }
        elseif (isset($_POST['search_character'])){
            $search_name=mysqli_real_escape_string($conn,$_POST['search_name']);
            $query="select * from script_prompts where character_name='$search_name' order by id desc";
            $result=mysqli_query($conn,$query);
            $len=mysqli_num_rows($result);

            if($len>0){
                while($row=mysqli_fetch_assoc($result)){
                    echo '<div class="scene-card">';
                    echo '<p><strong>Character: </strong> '.$row['character_name'].'</p>';
                    echo '<p><strong>Action: </strong> '.$row['expression'].'</p>';
                    echo '<p><strong>Scipt: </strong> '.$row['dialogue'].'</p>';
                    echo '</div>';
                }
            }
            else{
                echo "<p style='color:red; font-weight: bold;'>No scene for character:".$search_name."</p>";
            }
        }
        else{
            echo "<p style='color:red;'> No button clicked yet</p>";
        }
        ?>
    </body>
 </html>