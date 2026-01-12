<?php
session_start();

// Check if admin is logged in (basic session check)
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin@gmail.com') {
    header("Location: log.html");
    exit();
}

$servername = "sql105.infinityfree.com";
$username   = "if0_39854408";
$password   = "chey3580";
$database   = "if0_39854408_student52";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Fetch all feedback, ordered by Name (or Email, Rating, your choice)
$result = $con->query("SELECT Name, Email, Rating, Comments FROM feedback ORDER BY Name ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard - SmartSuggest</title>
<style>
  /* Reset and base */
  body {
    margin: 0; padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9fbfd;
    color: #34495e;
  }
  .sidebar {
    position: fixed;
    top: 0; left: 0;
    height: 100vh;
    width: 240px;
    background: #2c3e50;
    box-shadow: 2px 0 12px rgba(0,0,0,0.15);
    padding-top: 40px;
  }
  .sidebar h2 {
    color: #ecf0f1;
    font-weight: 700;
    text-align: center;
    margin-bottom: 50px;
    letter-spacing: 1.3px;
    font-size: 1.8rem;
  }
  .sidebar ul {
    list-style: none;
    padding: 0;
    margin: 0 0 30px 0;
  }
  .sidebar ul li {
    margin-bottom: 22px;
  }
  .sidebar ul li a {
    color: #ecf0f1;
    text-decoration: none;
    display: block;
    padding: 16px 40px;
    font-size: 1.1rem;
    transition: background-color 0.3s ease;
    border-radius: 6px;
  }
  .sidebar ul li a:hover,
  .sidebar ul li a.active {
    background: #2980b9;
    color: white;
    font-weight: 600;
  }
  .main {
    margin-left: 240px;
    padding: 48px 40px;
    min-height: 100vh;
    background: white;
    box-sizing: border-box;
  }
  header h1 {
    font-weight: 700;
    font-size: 2.3rem;
    margin-bottom: 30px;
    color: #22313f;
  }
  .section-card {
    margin-bottom: 40px;
    padding: 30px 38px;
    border-radius: 12px;
    box-shadow: 0 9px 20px rgb(38 57 72 / 12%);
    background-color: #ffffff;
    transition: box-shadow 0.3s ease;
  }
  .section-card:hover {
    box-shadow: 0 12px 30px rgb(41 128 185 / 22%);
  }
  .section-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #34495e;
    margin-bottom: 24px;
  }
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px;
  }
  th, td {
    padding: 14px 18px;
    text-align: left;
    vertical-align: middle;
  }
  thead th {
    background: #2980b9;
    color: #ecf0f1;
    font-weight: 600;
    font-size: 1rem;
    border-top-left-radius: 6px;
    border-top-right-radius: 6px;
  }
  tbody tr {
    background: #f6f9fc;
    box-shadow: 0 3px 16px rgb(41 128 185 / 7%);
    border-radius: 8px;
  }
  tbody tr:hover {
    background: #e3f0fe;
  }
  select, textarea {
    font-family: inherit;
    font-size: 1rem;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1.5px solid #bdc3c7;
    transition: border-color 0.26s ease;
    width: 130px;
    box-sizing: border-box;
  }
  textarea {
    min-height: 42px;
    width: 160px;
    resize: vertical;
  }
  select:focus, textarea:focus {
    border-color: #2980b9;
    outline: none;
  }
  .save-btn {
    background-color: #2980b9;
    color: #fff;
    border: none;
    padding: 9px 24px;
    font-size: 1rem;
    border-radius: 7px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  .save-btn:hover {
    background-color: #1a5276;
  }
  .no-data {
    text-align: center;
    color: #7f8c8d;
    font-style: italic;
    padding: 25px 0;
    font-size: 1.1rem;
  }
  @media (max-width: 900px) {
    .sidebar { width: 100%; height:auto; position: relative; padding: 20px; }
    .main { margin-left: 0; padding: 30px 20px; }
    select, textarea { width: 100%; }
  }
</style>
<script>
  function showSection(section) {
    document.getElementById('feedback').style.display = section === 'feedback' ? 'block' : 'none';
    document.getElementById('users').style.display = section === 'users' ? 'block' : 'none';
    document.getElementById('feedbackLink').classList.toggle('active', section === 'feedback');
    document.getElementById('usersLink').classList.toggle('active', section === 'users');
  }
  window.onload = function() {
    showSection('feedback');
  };
</script>
</head>
<body>
  <nav class="sidebar">
    <h2>SmartSuggest Admin</h2>
    <ul>
      <li><a href="#" id="feedbackLink" class="active" onclick="showSection('feedback');return false;">Feedbacks</a></li>
      <li><a href="#" id="usersLink" onclick="showSection('users');return false;">Users</a></li>
         <li><a href="index.html">Logout</a></li>
    </ul>
  </nav>

  <main class="main">
    <header>
      <h1>Dashboard Overview</h1>
    </header>

    <!-- Feedback Section -->
    <form method="post" action="update_feedback.php">
      <section class="section-card" id="feedback">
        <h2 class="section-title">All Feedbacks</h2>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Report Type</th>
              <th>Verified</th>
              <th>On Progress</th>
              <th>Comments</th>
              <th>Admin Notes</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0):
              while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['Name']) ?></td>
              <td><?= htmlspecialchars($row['Email']) ?></td>
              <td><?= htmlspecialchars($row['Rating']) ?></td>

              <td>
                <select name="verified[<?= $row['Email'] ?>]" aria-label="Verified status for <?= htmlspecialchars($row['Name']) ?>">
                  <option value="0" <?= empty($row['verified']) ? 'selected' : '' ?>>Not Verified</option>
                  <option value="1" <?= !empty($row['verified']) ? 'selected' : '' ?>>Verified</option>
                </select>
              </td>

              <td>
                <select name="on_progress[<?= $row['Email'] ?>]" aria-label="On Progress status for <?= htmlspecialchars($row['Name']) ?>">
                  <option value="0" <?= empty($row['on_progress']) ? 'selected' : '' ?>>No</option>
                  <option value="1" <?= !empty($row['on_progress']) ? 'selected' : '' ?>>Yes</option>
                </select>
              </td>

              <td style="white-space: pre-wrap;"><?= nl2br(htmlspecialchars($row['Comments'])) ?></td>

              <td>
                <textarea name="admin_notes[<?= $row['Email'] ?>]" rows="2" aria-label="Admin notes for <?= htmlspecialchars($row['Name']) ?>"><?= htmlspecialchars($row['admin_notes'] ?? '') ?></textarea>
              </td>

              <td>
                <button type="submit" name="update" value="<?= $row['Email'] ?>" class="save-btn" aria-label="Save feedback for <?= htmlspecialchars($row['Name']) ?>">Save</button>
              </td>
            </tr>
            <?php endwhile; else: ?>
              <tr><td colspan="8" class="no-data">No feedback available.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>
    </form>

    <!-- Users Section -->
    <section class="section-card" id="users" style="display:none;">
      <h2 class="section-title">Registered Users</h2>
      <table>
        <thead>
          <tr>
            <th>Name</th><th>Email</th><th>Registered Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (isset($user_result) && $user_result->num_rows > 0):
            while ($user = $user_result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($user['Name']) ?></td>
            <td><?= htmlspecialchars($user['Email']) ?></td>
            <td><?= htmlspecialchars($user['Registered_at']) ?></td>
          </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="3" class="no-data">No users registered.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
<?php
$con->close();
?>  