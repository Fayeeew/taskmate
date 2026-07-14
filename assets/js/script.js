// ================= DARK MODE =================
function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
    if(document.body.classList.contains("dark-mode")) {
        localStorage.setItem("dark", "true");
    } else {
        localStorage.removeItem("dark");
    }
}

window.addEventListener('load', function(){
    if(localStorage.getItem("dark")) {
        document.body.classList.add("dark-mode");
    }
});

// ================= DELETE TASK =================
function deleteTask(id) {
    if(confirm("Yakin ingin menghapus task ini?")) {
        fetch("../task/delete.php?id=" + id)
            .then(() => location.reload());
    }
}

// ================= DRAG & DROP =================
let draggedTask = null;

function dragStart(e){
    draggedTask = e.target.closest('.kanban-task');
    if(draggedTask) {
        draggedTask.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
    }
}

function dragEnd(e){
    if(draggedTask) {
        draggedTask.classList.remove('dragging');
    }
}

function allowDrop(e){
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
}

function dragLeave(e){
    e.preventDefault();
}

function drop(e, status){
    e.preventDefault();
    if(!draggedTask) return;

    const column = e.target.closest('.kanban-column');
    if(!column) return;

    const container = column.querySelector('.kanban-tasks');
    if(!container) return;

    container.appendChild(draggedTask);

    const taskId = draggedTask.id.replace('task', '');
    
    fetch('../task/update_status.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + taskId + '&status=' + status
    });

    draggedTask = null;
}
