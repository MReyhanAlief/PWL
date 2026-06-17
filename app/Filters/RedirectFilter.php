<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RedirectFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Redirect filter - process before request
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Redirect filter - process after request
    }
}
