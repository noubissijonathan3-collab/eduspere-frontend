<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DetectPortal
{
    const PORTAL_PUBLIC = 'public';
    const PORTAL_ADMIN = 'admin';
    const PORTAL_SCHOOL = 'school';
    const PORTAL_TEACHER = 'teacher';
    const PORTAL_STUDENT = 'student';
    const PORTAL_PARENT = 'parent';

    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $domain = config('app.domain');

        if (str_starts_with($host, "platform.")) {
            $portal = self::PORTAL_ADMIN;
        } elseif (str_starts_with($host, "dashboard.")) {
            $portal = self::PORTAL_SCHOOL;
        } elseif (str_starts_with($host, "teacher.")) {
            $portal = self::PORTAL_TEACHER;
        } elseif (str_starts_with($host, "student.")) {
            $portal = self::PORTAL_STUDENT;
        } elseif (str_starts_with($host, "parent.")) {
            $portal = self::PORTAL_PARENT;
        } else {
            $portal = self::PORTAL_PUBLIC;
        }

        config(['app.portal' => $portal]);
        view()->share('portal', $portal);

        return $next($request);
    }
}
