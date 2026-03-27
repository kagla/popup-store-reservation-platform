<!DOCTYPE html>
<html>
<head><title>결제 취소</title></head>
<body>
<script>
    alert('결제가 취소되었습니다.');
    window.close();
    if (!window.closed) {
        window.location.href = '{{ url()->previous() }}';
    }
</script>
</body>
</html>
