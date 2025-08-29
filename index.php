<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Add a post
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_post'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("INSERT INTO posts (title, content) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $content);
    $stmt->execute();
    $stmt->close();
}

// Delete a post
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// Update a post
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_post'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    $stmt = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $stmt->bind_param("ssi", $title, $content, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// Fetch posts
$result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
?>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>! <a href="logout.php">Logout</a></h2>

<h3>Add Post</h3>
<form method="post" action="">
    Title: <input type="text" name="title" required><br>
    Content:<br>
    <textarea name="content" required></textarea><br>
    <button type="submit" name="add_post">Add Post</button>
</form>

<h3>Posts</h3>
<?php while ($row = $result->fetch_assoc()) { ?>
    <div>
        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
        <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
        <small>Created at: <?php echo $row['created_at']; ?></small><br>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
    </div>
<?php } ?>
