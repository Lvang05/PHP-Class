<?php

namespace App\Models;

use CodeIgniter\Model;
use mysql_xdevapi\Exception;
use http\QueryString;

class Race extends Model
{
    public function get_races($memberKey)
    {
        // Connect to db
        $db = db_connect();

        $sql = "
          SELECT r.raceID, r.raceName, r.raceLocation, r.raceDescription, r.raceDatetime
            FROM race r
            INNER JOIN member_race mr ON r.raceID = mr.raceID
            INNER JOIN memberLogin ml ON ml.memberID = mr.memberID
            WHERE ml.memberKey = '$memberKey'";
        $query = $db->query($sql);

        return $query->getResultArray();
    }

    public function get_race($id)
    {
        // Connect to db
        $db = db_connect();

        return $db->query(
            "SELECT race.* FROM race
                    JOIN member_race ON member_race.raceID = race.raceID
                    WHERE race.raceID = ? AND member_race.memberID = ?",
            [$id, session()->get('memberID')]
        )->getRowArray();
    }
    public function add_race($name, $location, $description, $date, $memberID, $roleID)
    {
            // Connect to db
            $db = db_connect();

            // Start Transaction
            $db->transStart();

            // 1. Insert the race
            $sql = "INSERT INTO race (racename, raceLocation, raceDescription, raceDatetime)
                    VALUES (?,?,?,?)";

            $db->query($sql,[$name,$location,$description,$date]);

            $raceID = $db->insertID(); // the new raceID;

            // 2. Link it to the member in the junction table
            $sql = "INSERT INTO member_race (memberID, raceID, roleID)
                    VALUES (?,?,?)";
            $db->query($sql,[$memberID, $raceID, $roleID]);

            $db->transComplete();

            if($db->transStatus() === false){
                return false; // Both INSERTS were rolled back!!
            }

            return $raceID;
    }

    public function update_race($id, $name, $location, $description, $date)
    {
        try {
            // Connect to db
            $db = db_connect();
            $sql = "UPDATE race 
                    SET raceName = ?, raceLocation =?, raceDescription = ?, raceDatetime = ? 
                    WHERE raceID = ?";

            $db->query($sql,[$name,$location,$description,$date,$id]);

            return true;

        }catch (mysqli_sql_exception $ex){
            echo $ex;
            exit();
        }
    }
    public function delete_race($id)
    {
            // Connect to db
            $db = db_connect();

            // Start transaction
            $db->transStart();

            // 1. Delete from race tbl
            $db->query('DELETE FROM race WHERE raceID = ?', [$id]);

            // 2. Delete from member race tbl
            $db->query('DELETE FROM member_race WHERE raceID = ?', [$id]);

            // Close transaction
            $db->transComplete();

            return $db->transStatus(); // True if race was deleted
    }

    public function get_runners($raceID)
    {
        return db_connect()->query(
            "SELECT m.memberID, m.memberName, m.memberEmail
            FROM member_race mr
            JOIN memberLogin m ON m.memberID = mr.memberID
            WHERE mr.raceID = ?
            AND mr.roleID = ?",
            [$raceID,3]
        )->getResultArray();
    }

    public function hasAccess($ApiKey)
    {
        $row = db_connect()->query(
            "SELECT COUNT(*) as total
            FROM memberLogin
            WHERE memberKey = ?
            AND roleID in (?,?)",
            [$ApiKey, 1, 2]
        )->getRow();

        return $row->total > 0;
    }

    public function add_runner($raceID, $memberID)
    {
        return db_connect()->query(
            "INSERT INTO member_race(memberID, raceID, roleID)
                    VALUES (?,?,?)",
            [$memberID, $raceID,3]
        );
    }
    public function delete_runner($raceID, $memberID)
    {
        $db = db_connect();
        $db->query(
            "DELETE FROM member_race
                    WHERE raceID = ? AND memberID = ? AND roleID = ?",
            [$raceID, $memberID,3]
        );

        return $db->affectedRows() > 0;
    }
}