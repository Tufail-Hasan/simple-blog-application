<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f8;
        padding: 40px;
    }

    .container {
        max-width: 800px;
        margin: auto;
        background: #ffffff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
        color: #333;
        margin-bottom: 20px;
    }

    h3 {
        color: #2c3e50;
    }

    p {
        color: #555;
        line-height: 1.6;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-top: 5px;
    }

    textarea {
        height: 120px;
    }

    button {
        background-color: #4f46e5;
        color: white;
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    button:hover {
        background-color: #4338ca;
    }

    .btn-link {
        text-decoration: none;
        background: #22c55e;
        color: white;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn-link:hover {
        background: #16a34a;
    }

    .post {
        border-bottom: 1px solid #ddd;
        padding: 15px 0;
    }

    .actions {
        margin-top: 10px;
    }

    .success {
        background: #dcfce7;
        color: #166534;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
    }
</style>

<div class="container">
    <h2>✏️ Edit Post</h2>

    <form method="POST" action="{{ route('posts.update',$post->id) }}">
        @csrf
        @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ $post->title }}">

        <br><br>

        <label>Content</label>
        <textarea name="content">{{ $post->content }}</textarea>

        <br><br>

        <button type="submit">Update Post</button>
    </form>
</div>
