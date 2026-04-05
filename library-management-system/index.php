<?php
$page_title = "Books Management";
require_once 'config/config.php';

// Handle form submissions
$message = '';
$message_type = '';

if ($_POST) {
    if (isset($_POST['add_book'])) {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $category = trim($_POST['category']);
        $year = $_POST['year_published'];
        $total_copies = (int)$_POST['total_copies'];
        
        if (!empty($title) && !empty($author) && !empty($category) && $total_copies > 0) {
            $stmt = $conn->prepare("INSERT INTO books (title, author, category, year_published, total_copies, available_copies) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssisii", $title, $author, $category, $year, $total_copies, $total_copies);
            if ($stmt->execute()) {
                $message = "Book added successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding book.";
                $message_type = "danger";
            }
        } else {
            $message = "Please fill all required fields correctly.";
            $message_type = "warning";
        }
    }
    
    if (isset($_POST['delete_book'])) {
        $book_id = (int)$_POST['book_id'];
        $stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
        $stmt->bind_param("i", $book_id);
        if ($stmt->execute()) {
            $message = "Book deleted successfully!";
            $message_type = "success";
        } else {
            $message = "Error deleting book.";
            $message_type = "danger";
        }
    }
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$books_query = "SELECT * FROM books";
if (!empty($search)) {
    $books_query .= " WHERE title LIKE ? OR author LIKE ?";
    $stmt = $conn->prepare($books_query);
    $search_param = "%$search%";
    $stmt->bind_param("ss", $search_param, $search_param);
} else {
    $stmt = $conn->prepare($books_query);
}
$stmt->execute();
$books_result = $stmt->get_result();
?>

<?php include 'includes/header.php'; ?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold text-primary mb-3"><i class="fas fa-book me-2"></i>Books Management</h2>
    </div>
</div>

<!-- Add Book Form -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Add New Book</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" class="form-control" name="title" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Author *</label>
                    <input type="text" class="form-control" name="author" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Category *</label>
                    <input type="text" class="form-control" name="category" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Year</label>
                    <input type="number" class="form-control" name="year_published" min="1900" max="2024" value="<?php echo date('Y'); ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label class="form-label">Total Copies *</label>
                    <input type="number" class="form-control" name="total_copies" min="1" required>
                                    </div>
            </div>
            <button type="submit" name="add_book" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Book
            </button>
        </form>
    </div>
</div>

<!-- Search and Books Table -->
<div class="row mb-4">
    <div class="col-md-6">
        <h5 class="mb-3"><i class="fas fa-search me-2"></i>Search Books</h5>
        <form method="GET" class="d-flex">
            <input type="text" class="form-control me-2" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by title or author...">
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-search"></i>
            </button>
            <?php if (!empty($search)): ?>
            <a href="index.php" class="btn btn-outline-secondary ms-2">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Books Inventory (<?php echo $books_result->num_rows; ?>)</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Year</th>
                        <th>Total</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($books_result->num_rows > 0): ?>
                        <?php while ($book = $books_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $book['book_id']; ?></td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo htmlspecialchars($book['category']); ?></span>
                            </td>
                            <td><?php echo $book['year_published'] ?: '-'; ?></td>
                            <td><span class="fw-bold"><?php echo $book['total_copies']; ?></span></td>
                            <td>
                                <span class="fw-bold <?php echo $book['available_copies'] == 0 ? 'text-danger' : 'text-success'; ?>">
                                    <?php echo $book['available_copies']; ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                                    <button type="submit" name="delete_book" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this book?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-book fa-3x mb-3 opacity-50"></i><br>
                                No books found<?php echo !empty($search) ? " for '$search'" : ''; ?>.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
