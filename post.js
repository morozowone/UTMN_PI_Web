async function loadPostDetails() {
    const params = new URLSearchParams(window.location.search);
    const postId = params.get('id');
    const container = document.getElementById('post-content');

    console.log("ID из URL:", postId);

    if (!postId) {
        container.innerHTML = "<h1>Ошибка: ID не найден в ссылке</h1>";
        return;
    }

    try {
        const [postRes, commentsRes] = await Promise.all([
            fetch(`https://jsonplaceholder.typicode.com/posts/${postId}`),
            fetch(`https://jsonplaceholder.typicode.com/posts/${postId}/comments`)
        ]);

        if (!postRes.ok) throw new Error('Пост не найден');

        const post = await postRes.json();
        const comments = await commentsRes.json();

        container.innerHTML = `
            <h1>${post.title}</h1>
            <p>${post.body}</p>
            <hr>
            <h3>Комментарии:</h3>
            <ul>
                ${comments.map(c => `<li>${c.body}</li>`).join('')}
            </ul>
        `;
    } catch (error) {
        container.innerHTML = `<p style="color: red;">${error.message}</p>`;
    }
}

document.addEventListener('DOMContentLoaded', loadPostDetails);