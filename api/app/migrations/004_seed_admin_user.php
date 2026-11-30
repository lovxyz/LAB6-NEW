<?php

class Seed_admin_user
{
    private $_lava;

    public function __construct()
    {
        $this->_lava = lava_instance();
        $this->_lava->call->database();
    }

    public function up()
    {
        $username = trim((string) (getenv('DEMO_ADMIN_USERNAME') ?: ''));
        $password = (string) (getenv('DEMO_ADMIN_PASSWORD') ?: '');

        if ($username === '' || $password === '') {
            throw new RuntimeException('DEMO_ADMIN_USERNAME and DEMO_ADMIN_PASSWORD must be set before seeding the admin user.');
        }

        $stmt = $this->_lava->db->raw(
            'SELECT id FROM users WHERE username = ? LIMIT 1',
            [$username]
        );

        if ($stmt->fetch(PDO::FETCH_ASSOC)) {
            return;
        }

        $email = $username . '@lab.local';
        $this->_lava->db->raw(
            'INSERT INTO users (username, email, password, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
            [$username, $email, password_hash($password, PASSWORD_BCRYPT), 'admin', 1]
        );
    }

    public function down()
    {
        $username = trim((string) (getenv('DEMO_ADMIN_USERNAME') ?: ''));

        if ($username !== '') {
            $this->_lava->db->raw('DELETE FROM users WHERE username = ? AND role = ?', [$username, 'admin']);
        }
    }
}
