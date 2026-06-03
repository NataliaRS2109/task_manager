<?php
// Serve assets from the Vite dev server during development
// and fall back to local compiled files in production.
function asset(string $file): string {
    if (getenv('APP_ENV') !== 'production') {
        return 'http://localhost:5173/' . $file;
    }
    return '/' . $file;
}
