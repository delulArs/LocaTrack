<?php
namespace App\Controllers\Api;

use App\Controllers\BaseApiController;
use App\Models\UserModel;
use App\Models\VendorModel;
use CodeIgniter\API\ResponseTrait;

class Auth extends BaseApiController
{
    use ResponseTrait;

    protected $modelName = UserModel::class;

    /** Register customer / vendor / admin */
    public function register()
    {
        $data = $this->request->getJSON(true);

        // hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        // insert user
        $userId = $this->model->insert($data);
        if (!$userId) {
            return $this->failValidationErrors($this->model->errors());
        }

        // if role == vendor, create vendors row
        if (($data['role'] ?? 'customer') === 'vendor') {
            $vendorModel = new VendorModel();
            $vendorModel->insert([
                'user_id' => $userId,
                'name' => $data['name'],
                'description' => $data['vendor_description'] ?? null,
                'lat' => $data['lat'] ?? null,
                'lng' => $data['lng'] ?? null
            ]);
        }

        return $this->respondCreated(['id' => $userId]);
    }

    /** Login – returns a simple token (JWT can be added later) */
    public function login()
    {
        $data = $this->request->getJSON(true);
        $user = $this->model->where('email', $data['email'] ?? '')->first();

        if (!$user || !password_verify($data['password'] ?? '', $user->password)) {
            return $this->failUnauthorized('Invalid credentials');
        }

        // regenerate session for security
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id' => $user->id,
            'role' => $user->role
        ]);

        // minimal token (user id + role) – replace with JWT later
        $token = base64_encode(json_encode([
            'uid' => $user->id,
            'role' => $user->role
        ]));

        return $this->respond([
            'token' => $token,
            'user' => $user
        ]);
    }

    /** Logout */
    public function logout()
    {
        session()->destroy();
        return $this->respond(['message' => 'Logged out']);
    }
}