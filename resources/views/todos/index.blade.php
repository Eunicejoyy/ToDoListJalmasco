<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>ToDo List</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @endif
    <style>
        :root {
            color-scheme: light;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }
        body {
            margin: 0;
        }
        .page-shell {
            min-height: 100vh;
            margin: 0;
            background: radial-gradient(circle at top, rgba(255, 218, 235, 0.65), rgba(255, 239, 245, 1) 45%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .todo-app {
            width: min(100%, 720px);
            background: white;
            border-radius: 32px;
            box-shadow: 0 30px 60px rgba(173, 52, 104, 0.12);
            padding: 2.5rem;
            border: 1px solid rgba(255, 204, 221, 0.6);
        }
        .header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .eyebrow {
            margin: 0 0 0.75rem;
            color: #d55889;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-size: 0.8rem;
        }
        .title {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.05;
            color: #a41e68;
        }
        .subtitle {
            margin-top: 0.75rem;
            color: #7a3e62;
            max-width: 32rem;
            margin-left: auto;
            margin-right: auto;
            font-size: 1rem;
            line-height: 1.7;
        }
        .todo-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.85rem;
            margin-bottom: 1.75rem;
        }
        .todo-form input {
            width: 100%;
            padding: 1rem 1.1rem;
            border: 1px solid rgba(220, 105, 149, 0.4);
            border-radius: 18px;
            background: rgba(255, 245, 250, 0.95);
            color: #4f253f;
            font-size: 1rem;
            outline: none;
        }
        .todo-form input:focus {
            border-color: #f06ca8;
            box-shadow: 0 0 0 4px rgba(246, 108, 168, 0.12);
        }
        .todo-form button {
            border: none;
            border-radius: 18px;
            padding: 1rem 1.2rem;
            background: linear-gradient(135deg, #f16aa7, #d3427a);
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: transform 150ms ease, box-shadow 150ms ease;
        }
        .todo-form button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 30px rgba(210, 83, 144, 0.18);
        }
        .todo-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 1rem;
        }
        .todo-list li {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(255, 235, 245, 0.95));
            border: 1px solid rgba(237, 125, 158, 0.22);
            border-radius: 22px;
            padding: 1.25rem 1.3rem;
            box-shadow: 0 12px 30px rgba(201, 91, 144, 0.08);
        }
        .todo-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .todo-title {
            font-size: 1rem;
            line-height: 1.6;
            color: #4d1a35;
            flex: 1;
        }
        .todo-title.completed {
            color: #a78aa7;
            text-decoration: line-through;
        }
        .todo-actions {
            display: flex;
            gap: 0.55rem;
            flex-wrap: wrap;
        }
        .action-form {
            margin: 0;
        }
        .btn {
            border: none;
            border-radius: 14px;
            padding: 0.7rem 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 120ms ease, box-shadow 120ms ease;
        }
        .btn:hover {
            transform: translateY(-1px);
        }
        .btn-toggle {
            background: #f7c5d8;
            color: #7c2350;
        }
        .btn-delete {
            background: #ffd5e4;
            color: #a22855;
        }
        .todo-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.75rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 174, 201, 0.35);
            color: #7a435f;
            font-size: 0.95rem;
        }
        .todo-footer a {
            color: #b42d6a;
            text-decoration: none;
            font-weight: 700;
        }
        .todo-count {
            margin: 0;
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        @media (max-width: 640px) {
            .todo-app {
                padding: 1.8rem;
            }
            .todo-form {
                grid-template-columns: 1fr;
            }
            .todo-list li {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="page-shell">
    <main class="todo-app">
        <header class="header">
            <p class="eyebrow">Your cozy task garden</p>
            <h1 class="title">ToDo List</h1>
            <p class="subtitle">A gentle, warm workspace for tracking tasks with a blush palette and elegant cards.</p>
        </header>

        <form action="/todos" method="POST" class="todo-form">
            @csrf
            <label class="sr-only" for="title">New todo</label>
            <input id="title" name="title" placeholder="Add a new task..." required autocomplete="off" />
            <button type="submit">Add task</button>
        </form>

        <section aria-label="Todo items">
            <ul class="todo-list">
                @foreach($todos as $todo)
                    <li>
                        <div class="todo-item">
                            <span class="todo-title {{ $todo->completed ? 'completed' : '' }}">{{ $todo->title }}</span>
                            <div class="todo-actions">
                                <form action="/todos/{{ $todo->id }}" method="POST" class="action-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="completed" value="{{ $todo->completed ? 0 : 1 }}" />
                                    <button type="submit" class="btn btn-toggle">{{ $todo->completed ? 'Undo' : 'Done' }}</button>
                                </form>
                                <form action="/todos/{{ $todo->id }}" method="POST" class="action-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Delete</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <footer class="todo-footer">
            <p class="todo-count">{{ $todos->count() }} tasks</p>
            <a href="/">Back</a>
        </footer>
    </main>
</body>
</html>
