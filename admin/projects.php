<?php
/**
 * Admin - Project Management Page
 */
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$db = getDB();

$projects = [];
$result = $db->query("SELECT * FROM projects ORDER BY created_at DESC");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $projects[] = $row;
}

$db->close();

$adminPage = 'projects';
require_once __DIR__ . '/includes/admin-header.php';
?>

<!-- Project Management -->
<div class="admin-table-wrapper">
    <div class="admin-table-header">
        <h2>Projects (<?php echo count($projects); ?>)</h2>
        <div class="admin-table-actions">
            <button class="btn btn-sm btn-primary" onclick="openModal('projectModal')"><i class="fas fa-plus"></i> Add Project</button>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($projects)): ?>
                    <tr><td colspan="7" style="text-align: center; padding: 40px; color: var(--gray);">No projects yet. Click "Add Project" to create one.</td></tr>
                <?php else: ?>
                    <?php foreach ($projects as $project):
                        $images = json_decode($project['images'], true);
                    ?>
                    <tr id="project-row-<?php echo $project['id']; ?>">
                        <td>#<?php echo $project['id']; ?></td>
                        <td>
                            <?php if (!empty($images) && isset($images[0])): ?>
                                <img src="<?php echo htmlspecialchars($images[0]); ?>" alt="" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px;">
                            <?php else: ?>
                                <div style="width:60px;height:45px;background:var(--light-gray);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--gray);"><i class="fas fa-image"></i></div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($project['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($project['category']); ?></td>
                        <td><small><?php echo htmlspecialchars(substr($project['description'], 0, 80)); ?>...</small></td>
                        <td><?php echo formatDate($project['created_at']); ?></td>
                        <td>
                            <div class="action-btns">
                                <button class="action-btn action-btn-delete" onclick="deleteProject(<?php echo $project['id']; ?>)" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Project Modal -->
<div id="projectModal" class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3>Add New Project</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <form id="projectForm" class="admin-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="projectTitle">Project Title *</label>
                    <input type="text" id="projectTitle" name="title" placeholder="e.g., Granite Chokhat Installation - Delhi" required>
                </div>

                <div class="form-group">
                    <label for="projectCategory">Category *</label>
                    <select id="projectCategory" name="category" required>
                        <option value="">Select Category</option>
                        <?php foreach (getProductCategories() as $cat): ?>
                            <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="projectDescription">Description</label>
                    <textarea id="projectDescription" name="description" placeholder="Describe the project..." rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Project Images</label>
                    <input type="file" name="project_images[]" accept="image/*" multiple style="padding: 8px; border: 2px solid var(--light-gray); border-radius: var(--border-radius); width: 100%;">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline btn-sm" onclick="closeModal('projectModal')">Cancel</button>
            <button class="btn btn-primary btn-sm" onclick="saveProject()"><i class="fas fa-save"></i> Save Project</button>
        </div>
    </div>
</div>

<script>
function saveProject() {
    var form = document.getElementById('projectForm');
    var formData = new FormData(form);
    formData.append('action', 'create');

    fetch('/admin/api/projects.php', {
        method: 'POST',
        body: formData
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Project added successfully');
            closeModal('projectModal');
            setTimeout(function() { location.reload(); }, 800);
        } else {
            showAdminAlert('error', data.message || 'Failed to save project');
        }
    });
}

function deleteProject(projectId) {
    if (!confirm('Are you sure you want to delete this project?')) return;

    fetch('/admin/api/projects.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete', project_id: projectId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            showAdminAlert('success', 'Project deleted');
            var row = document.getElementById('project-row-' + projectId);
            if (row) row.remove();
        }
    });
}
</script>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
