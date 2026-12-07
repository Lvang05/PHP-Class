<?php

namespace App\Models;

use CodeIgniter\Model;

class Member extends Model
{
    public function register_user($name, $email, $password)
    {
        // Connect to the database
        $db = db_connect();

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Create a random key
        $memberKey = bin2hex(random_bytes(32));

        // SQL insert
        $sql = 'INSERT INTO memberLogin (memberName, memberEmail, memberPassword, roleID,memberKey)
            values(?,?,?,2,?)';

        // Execute the query and safely insert the values
        $db->query($sql, [$name, $email, $hashedPassword, $memberKey]);

        // Return the new memberID
        return $db->insertID();
    }
    public function user_login($email, $password)
    {
        // Connect to the db.
        $db = db_connect();

        // SQL query to find a member by email.
        $sql = 'SELECT memberEmail, memberID,memberPassword,roleID, memberName, memberKey
        FROM memberLogin
        WHERE memberEmail = ?';

        // Execute the query safely
        $query = $db->query($sql,[$email]);

        // Get the first matching record.
        // Returns null if no member is found.
        $row = $query->getRow();

        if($row != null){
            // Get the hashed password with the stored hash.
            $DBPass = $row->memberPassword;
            $IsPasswordGood = password_verify($password, $DBPass);

            if($IsPasswordGood){
                // Get the session service and start a session
                $this->session = service('session');
                $this->session->start();

                // Store the users information in the session
                // This allows the app to access these values on other pages
                $this->session->set('roleID', $row->roleID); // Users role
                $this->session->set('memberName', $row->memberName); // Member name
                $this->session->set('memberKey', $row->memberKey);
                $this->session->set('memberID', $row->memberID); // Member ID

                // return true to indicate a successful login
                return true;
            }else{
                return false;
            }
        }else{
            // Email was not found in the database
            return false;
        }
    }
}