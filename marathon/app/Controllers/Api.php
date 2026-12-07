<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use App\Models\Race;
use App\Models\Member;

class Api extends BaseController
{
    use ResponseTrait;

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
        $json = $this->request->getJSON(true);

        if ($json === null) {
            return $this->respond(["message" => "Invalid JSON"], 400);
        }

        $ApiKey = $json["ApiKey"] ?? null;
        $RaceID = $json["RaceID"] ?? null;
        $MemberID = $json["MemberID"] ?? null;

        $Race = new Race();

        if (!$Race->hasAccess($ApiKey)) {
            return $this->respond(["message" => "Access Denied"], 403);
        }

        try {
            $Race->add_runner($RaceID, $MemberID);
            return $this->respondCreated(["message" => "Runner Added!"]);
        } catch (\Throwable $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                return $this->respond(["message" => "Runner already registered"], 409);
            }
            return $this->respond(["message" => "Error adding runner"], 500);
        }
    }

    public function delete_runner()
    {
        $json = $this->request->getJSON(true);
        $ApiKey = $json["ApiKey"];
        $RaceID = $json["RaceID"];
        $MemberID = $json["MemberID"];

        $Race = new Race();
        if ($Race->hasAccess($ApiKey)) {
            $Race->delete_runner($RaceID, $MemberID);
            return $this->respond(["message" => "Runner Deleted!"]);
        }
        return $this->failForbidden("Access Denied");
    }
}