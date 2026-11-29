<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Mở bài tập' }}</title>
</head>
<body>
    <p role="status">{{ $status ?? 'Đang chuẩn bị mở bài tập…' }}</p>
    <script nonce="{{ $nonce }}">
        (() => {
            let started = false;
            window[@json($launchFunction ?? 'HomeworkWebviewLaunch')] = ticket => {
                if (window.top !== window.self || started || typeof ticket !== 'string' || !/^[A-Za-z0-9]{64}$/.test(ticket)) return false;
                started = true;
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = @json($consumeUrl);
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = @json(csrf_token());
                form.append(csrfInput);
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ticket';
                input.value = ticket;
                form.append(input);
                document.body.append(form);
                form.submit();
                return true;
            };
        })();
    </script>
</body>
</html>
