<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use App\Models\Race;
use App\Models\Member;
class Api extends BaseController
{
    use ResponseTrait; // gives us a respond(), failForbidden(). etc

    public function get_races($ApiKey)
    {
        $Race = new Race();
        $data = $Race->get_races($ApiKey);

        return $this->respond($data);
    }

    public function get_runners($RaceID)
    {
        $Race = new Race();
        $data = $Race->get_runners($RaceID);

        return $this->respond($data);
    }

    public function add_runner()
    {
        $json = $this->request->getJSON(true); // read the JSON body as an array
        $ApiKey = $json["ApiKey"];
        $RaceID = $json["RaceID"];
        $MemberID = $json["MemberID"];

        $Race = new Race();
        if($Race->hasAccess($ApiKey)){
            $Race->add_runner($MemberID, $RaceID);
            return $this->respondCreated(["message" => "Runner Added!"]);
        }
        return $this->failForbidden("Access Denied");
    }

    public function delete_runner()
    {
        $json = $this->request->getJSON(true); // read the JSON body as an array
        $ApiKey = $json["ApiKey"];
        $RaceID = $json["RaceID"];
        $MemberID = $json["MemberID"];

        $Race = new Race();
        if($Race->hasAccess($ApiKey)){
            $Race->delete_runner($MemberID, $RaceID);
            return $this->respondCreated(["message" => "Runner Deleted!"]);
        }
        return $this->failForbidden("Access Denied");
    }
}