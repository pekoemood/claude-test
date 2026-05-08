<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todoリスト</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f5f5f5; padding: 2rem; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { font-size: 1.8rem; margin-bottom: 1.5rem; color: #333; }
        .form { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; }
        .form input { flex: 1; padding: 0.6rem 1rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .form button { padding: 0.6rem 1.2rem; background: #4f46e5; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .form button:hover { background: #4338ca; }
        .error { color: #dc2626; font-size: 0.875rem; margin-bottom: 1rem; }
        .todo-list { list-style: none; }
        .todo-item { display: flex; align-items: center; gap: 0.75rem; background: white; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .todo-item.completed span { text-decoration: line-through; color: #9ca3af; }
        .todo-item span { flex: 1; font-size: 1rem; }
        .btn-toggle { background: none; border: 2px solid #4f46e5; border-radius: 50%; width: 24px; height: 24px; cursor: pointer; }
        .todo-item.completed .btn-toggle { background: #4f46e5; }
        .btn-delete { background: none; border: none; color: #ef4444; cursor: pointer; font-size: 1.2rem; line-height: 1; }
        .btn-delete:hover { color: #dc2626; }
        .empty { color: #9ca3af; text-align: center; padding: 2rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Todoリスト</h1>

        <form action="{{ route('todos.store') }}" method="POST" class="form">
            @csrf
            <input type="text" name="title" placeholder="新しいタスクを入力..." value="{{ old('title') }}" autofocus>
            <button type="submit">追加</button>
        </form>

        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        @if ($todos->isEmpty())
            <p class="empty">タスクはありません。</p>
        @else
            <ul class="todo-list">
                @foreach ($todos as $todo)
                    <li class="todo-item {{ $todo->completed ? 'completed' : '' }}">
                        <form action="{{ route('todos.update', $todo) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-toggle" title="完了切り替え"></button>
                        </form>
                        <span>{{ $todo->title }}</span>
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete" title="削除">×</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</body>
</html>
