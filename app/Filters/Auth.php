<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\User;
use App\Models\Profil;

class Auth implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|string|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->get('logged_in') && isset($_COOKIE['remember_token'])) {
            $token = $_COOKIE['remember_token'];
            $userModel = new User();
            $profilModel = new Profil();
            $user = $userModel->gettoken($token);
            $cek = $profilModel->get($user['id_user']);

            if ($user) {
                session()->set([
                    'id_user'  => $user['id_user'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'foto'     => $cek['foto'],
                    'logged_in'=> true
                ]);
            }
        }
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        if ($arguments) {
            $role = session()->get('role');
            $roleMap = ['1' => 'admin', '2' => 'guru', '3' => 'school_admin'];
            $currentRole = $roleMap[$role] ?? null;
            if (!in_array($currentRole, $arguments)) {
                return redirect()->to('/unauthorized');
            }
        }
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
