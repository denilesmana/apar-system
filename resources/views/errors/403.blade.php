@include('errors.layout', ['code' => 403, 'title' => 'Akses ditolak', 'message' => $exception->getMessage() ?: 'Anda tidak punya akses ke halaman ini.'])
