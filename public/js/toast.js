function createToast({ type = "warning", message, } = {}) {
    const types = ['success', 'error', 'warning', 'info'];
    const toast = document.createElement("div");

    let duration = 3000;

    if(!types.includes(type)){
        type = "warning";
    }

    if(type != "success"){
        duration = 5000;
    }

    toast.className = "toast";
    toast.setAttribute("toast-type", type);
    toast.innerHTML = `
            <div class="toast-type toast-${type}"></div>
            <div class="toast-content">
                <p>${message}</p>
            </div>
    `;

    document.body.appendChild(toast);

    toast.timeout = setTimeout(() => {
        closeToast(toast);
    }, duration);

    return toast;
}

function closeToast(toast) {
    if (!toast) return;

    clearTimeout(toast.timeout);
    toast.remove();
    document.getElementById("toast-call")?.remove();
}