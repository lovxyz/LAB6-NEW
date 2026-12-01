<?php

class Sync_admin_credentials
{
    private $_lava;

    public function __construct()
    {
        $this->_lava = lava_instance();
        $this->_lava->call->database();
    }

    public function up()
    {
        $username = trim((string) (getenv('ADMIN_USER') ?: getenv('DEMO_ADMIN_USERNAME') ?: ''));
        $password = (string) (getenv('ADMIN_PASSWORD') ?: getenv('DEMO_ADMIN_PASSWORD') ?: '');

        if ($username === '' || $password === '') {
            throw new RuntimeException('ADMIN_USER and ADMIN_PASSWORD must be set before synchronizing the admin user.');
        }

        $stmt = $this->_lava->db->raw(
            'SELECT id FROM users WHERE username = ? LIMIT 1',
            [$username]
        );
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        if ($existing) {
            $this->_lava->db->raw(
                'UPDATE users SET password = ?, role = ?, is_active = ? WHERE id = ?',
                [$passwordHash, 'admin', 1, (int) $existing['id']]
            );
            return;
        }

        $email = $username . '@lab.local';
        $this->_lava->db->raw(
            'INSERT INTO users (username, email, password, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, NOW())',
            [$username, $email, $passwordHash, 'admin', 1]
        );
    }

    public function down()
    {
        $username = trim((string) (getenv('ADMIN_USER') ?: getenv('DEMO_ADMIN_USERNAME') ?: ''));
        if ($username !== '') {
            $this->_lava->db->raw('DELETE FROM users WHERE username = ? AND role = ?', [$username, 'admin']);
        }
    }
}
