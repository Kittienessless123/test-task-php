<?php

namespace Server\Config\Seeders;

class UserSeeder
{
    public function run($db): void
    {
        $db->execute("DELETE FROM users");
        
        $users = [
            [
                'id' => $this->generateUuid(),
                'login' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'first_name' => 'Admin',
                'last_name' => 'System',
                'gender' => 'male',
                'birth_date' => '1990-01-01'
            ],
            [
                'id' => $this->generateUuid(),
                'login' => 'john_doe',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'John',
                'last_name' => 'Doe',
                'gender' => 'male',
                'birth_date' => '1985-05-15'
            ],
            [
                'id' => $this->generateUuid(),
                'login' => 'jane_smith',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'gender' => 'female',
                'birth_date' => '1992-08-22'
            ],
            [
                'id' => $this->generateUuid(),
                'login' => 'mike_johnson',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'gender' => 'male',
                'birth_date' => '1988-11-30'
            ],
            [
                'id' => $this->generateUuid(),
                'login' => 'sarah_wilson',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'gender' => 'female',
                'birth_date' => '1995-03-10'
            ]
        ];
        
        foreach ($users as $user) {
            $sql = "INSERT INTO users (
                        id, 
                        login, 
                        password, 
                        first_name, 
                        last_name, 
                        gender, 
                        birth_date
                    ) VALUES (
                        :id, 
                        :login, 
                        :password, 
                        :first_name, 
                        :last_name, 
                        :gender, 
                        :birth_date
                    )";
            
            $db->execute($sql, $user);
        }
        
        echo "✅ Inserted " . count($users) . " users with UUIDs\n";
    }

    private function generateUuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}