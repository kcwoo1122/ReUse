<?php 
include 'dbconn.php'; 
include 'header.php'; 

// --- HANDLE ADD RULE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_rule'])) {
    $desc = $conn->real_escape_string($_POST['rule_desc']);
    $cat = $conn->real_escape_string($_POST['category']);
    
    if(!empty($desc) && !empty($cat)){
        $conn->query("INSERT INTO rules (description, category) VALUES ('$desc', '$cat')");
        echo "<script>alert('Rule Added!');</script>";
    }
}

// --- HANDLE DELETE RULE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_rule'])) {
    $rule_id = intval($_POST['rule_id']);
    
    if($rule_id > 0){
        $conn->query("DELETE FROM rules WHERE id = $rule_id");
        echo "<script>alert('Rule Deleted!');</script>";
    }
}
?>

<main>
    <div class="form-wrapper">
        <div class="toggle-buttons">
            <button class="toggle-btn active" onclick="showForm('add')">Add Rule</button>
            <button class="toggle-btn" onclick="showForm('delete')">Delete Rule</button>
        </div>

        <div id="add-section" class="form-box">
            <h2>Add Rule</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <input type="text" name="rule_desc" class="form-control" placeholder="Enter new rule description..." required>
                </div>
                <div class="form-group">
                    <select name="category" class="form-control" required>
                        <option value="" disabled selected>Dropdown Category</option>
                        <option value="plastic">Reducing Plastic</option>
                        <option value="energy">Saving Energy</option>
                        <option value="recycling">Recycling</option>
                    </select>
                </div>
                <button type="submit" name="add_rule" class="confirm-btn">Confirm</button>
            </form>
        </div>

        <div id="delete-section" class="form-box" style="display: none;">
            <h2>Delete Rule</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <select name="rule_id" class="form-control" required>
                        <option value="" disabled selected>Select Rule to Delete</option>
                        <?php
                        // Dynamically fetch rules for the dropdown
                        $res = $conn->query("SELECT * FROM rules");
                        if ($res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                echo "<option value='".$row['id']."'>Rule #".$row['id'].": ".$row['description']."</option>";
                            }
                        } else {
                            echo "<option disabled>No rules found</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="delete_rule" class="confirm-btn">Confirm</button>
            </form>
        </div>
    </div>
</main>

<script>
    // Simple JavaScript to toggle between the Add and Delete forms
    function showForm(type) {
        const addSection = document.getElementById('add-section');
        const deleteSection = document.getElementById('delete-section');
        const buttons = document.querySelectorAll('.toggle-btn');

        if (type === 'add') {
            addSection.style.display = 'block';
            deleteSection.style.display = 'none';
            buttons[0].classList.add('active');
            buttons[1].classList.remove('active');
        } else {
            addSection.style.display = 'none';
            deleteSection.style.display = 'block';
            buttons[0].classList.remove('active');
            buttons[1].classList.add('active');
        }
    }
</script>

</body>
</html>