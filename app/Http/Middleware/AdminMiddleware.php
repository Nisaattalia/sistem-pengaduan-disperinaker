<?php 
 
namespace App\Http\Middleware; 
 
use Closure; 
use Illuminate\Http\Request; 
use Symfony\Component\HttpFoundation\Response; 
 
class AdminMiddleware 
{ 
    public function handle(Request $request, Closure $next): Response 
    { 
        // jika belum login, redirect ke halaman login
        if (!auth()->check()) { 
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        } 
 
        // jika bukan admin, tampilkan error 403
        if (auth()->user()->role != 'admin') { 
            abort(403, 'AKSES DITOLAK. Anda tidak memiliki hak akses sebagai administrator.');
        } 
 
        return $next($request); 
    } 
}