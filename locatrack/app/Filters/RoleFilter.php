<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->has('logged_in')) {
            return service('response')->setJSON(['error' => 'Unauthorized'])->setStatusCode(401);
        }
        if ($arguments && !in_array($session->get('role'), $arguments)) {
            return service('response')->setJSON(['error' => 'Forbidden'])->setStatusCode(403);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
