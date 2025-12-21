if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}

function init() {
    const treeData = {
        name: 'Диск C:',
        isDirectory: true,
        children: [
            {
                name: 'Program Files',
                isDirectory: true,
                children: [
                    {
                        name: 'NodeJS',
                        isDirectory: true,
                        children: [
                            { name: 'node.exe', isDirectory: false, children: [] },
                            { name: 'npm.cmd', isDirectory: false, children: [] }
                        ]
                    },
                    {
                        name: 'Google',
                        isDirectory: true,
                        children: [
                            { name: 'Chrome.exe', isDirectory: false, children: [] },
                            { name: 'chrome.dll', isDirectory: false, children: [] }
                        ]
                    }
                ]
            },
            {
                name: 'Users',
                isDirectory: true,
                children: [
                    {
                        name: 'Documents',
                        isDirectory: true,
                        children: [
                            { name: 'report.docx', isDirectory: false, children: [] },
                            { name: 'presentation.pptx', isDirectory: false, children: [] }
                        ]
                    },
                    {
                        name: 'Downloads',
                        isDirectory: true,
                        children: [
                            { name: 'setup.exe', isDirectory: false, children: [] },
                            { name: 'image.png', isDirectory: false, children: [] }
                        ]
                    }
                ]
            }
        ]
    };

    const treeView = new TreeView(document.getElementById('tree-container'), treeData);
    treeView.render();
    treeView.init();

    function TreeView(container, data) {
        this.container = container;
        this.data = data;

        this.init = function () {
            this.container.addEventListener('click', (event) => {
                const toggleButton = event.target.closest('[data-toggle]');
                if (toggleButton) {
                    const node = toggleButton.closest('[data-node]');
                    this.toggleNode(node);
                }
            });
        };

        this.render = function () {
            this.container.innerHTML = this.renderNode(this.data);
        };

        // Рекурсивный рендеринг узлов дерева
        this.renderNode = function (nodeData) {
            let html = `
                <div class="tree-node" data-node>
                    <div class="tree-node__header">
                        <div class="tree-node__toggle">
                            ${nodeData.isDirectory ? '<img class="tree-node__icon tree-node__toggle-icon" src="assets/images/chevron-down.png" alt="toggle" data-toggle>' : ''}
                        </div>
                        <img class="tree-node__icon" src="${nodeData.isDirectory ? 'assets/images/folder.png' : 'img/file.png'}" alt="${nodeData.isDirectory ? 'folder' : 'file'}">
                        <span class="tree-node__name">${nodeData.name}</span>
                    </div>`;

            if (nodeData.isDirectory && nodeData.children.length > 0) {
                html += '<div class="tree-node__children">';
                nodeData.children.forEach(child => {
                    html += this.renderNode(child); // Рекурсия
                });
                html += '</div>';
            }

            html += '</div>';
            return html;
        };

        // Переключение состояния узла (свернуть/развернуть)
        this.toggleNode = function (node) {
            node.classList.toggle('tree-node_expanded');
        };
    }
}