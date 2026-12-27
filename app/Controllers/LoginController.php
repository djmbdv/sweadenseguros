<?php 
namespace App\Controllers;  
use CodeIgniter\Controller;
use Config\Services;
use App\Models\UserModel;
  
class LoginController extends Controller
{
    public function index()
    {
        helper(['form']);
        echo view('login', [
            'turnstileSiteKey' => $this->getTurnstileSiteKey(),
            'turnstileEnabled' => $this->isTurnstileEnabled(),
        ]);
    } 
  
    public function loginAuth()
    {
        $session = session();

        if ($this->isTurnstileEnabled() && ! $this->validateTurnstile()) {
            $session->setFlashdata('msg', 'Verificacion Turnstile no valida. Intente nuevamente.');
            return redirect()->to(app_url('login'));
        }

        $userModel = new UserModel();
        $email = $this->request->getVar('user');
        $password = $this->request->getVar('password');
        
        $data = $userModel->where('user', $email)->first();
        
        if($data){
            $pass = $data['password'];
            $authenticatePassword = password_verify($password, $pass);
            if($authenticatePassword){
                $ses_data = [
                    'id' => $data['id'],
                    'name' => $data['name'],
                    'email' => $data['user'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to(app_url());
            
            }else{
                $session->setFlashdata('msg', 'Clave incorrecta.');
                return redirect()->to(app_url('login'));
            }
        }else{
            $session->setFlashdata('msg', 'Usuario no existe.');
            return redirect()->to(app_url('login'));
        }
    }

    function logout(){
        $session = session();
        $session->destroy();
        return redirect()->to(app_url('login'));
    }

    private function isTurnstileEnabled(): bool
    {
        return $this->getTurnstileSiteKey() !== '' && $this->getTurnstileSecretKey() !== '';
    }

    private function getTurnstileSiteKey(): string
    {
        return trim((string) env('turnstile.siteKey', ''));
    }

    private function getTurnstileSecretKey(): string
    {
        return trim((string) env('turnstile.secretKey', ''));
    }

    private function validateTurnstile(): bool
    {
        $token = trim((string) $this->request->getVar('cf-turnstile-response'));

        if ($token === '') {
            return false;
        }

        try {
            $client = Services::curlrequest([], null, null, false);
            $response = $client->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'form_params' => [
                    'secret' => $this->getTurnstileSecretKey(),
                    'response' => $token,
                    'remoteip' => $this->request->getIPAddress(),
                ],
                'http_errors' => false,
                'timeout' => 10,
            ]);

            $body = json_decode($response->getBody(), true);

            return is_array($body) && ($body['success'] ?? false) === true;
        } catch (\Throwable $exception) {
            log_message('error', 'Turnstile validation failed: {message}', ['message' => $exception->getMessage()]);

            return false;
        }
    }
}