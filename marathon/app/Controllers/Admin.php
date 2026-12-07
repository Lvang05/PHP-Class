<?php

namespace App\Controllers;

use App\Models\Race;

class Admin extends BaseController
{
    public function index(): string
    {
        return view('welcome_admin');
    }
    public function manage_marathon()
    {
        $this->session = service('session');
        $this->session->start();

        $memberKey = session()->get('memberKey');

        $race = new Race();
        $data['races'] = $race->get_races($memberKey);

        return view('manage_marathon', $data);
    }

    public function add_race()
    {
        $race = new Race();

        // Get the form values from the form.
        $name = $this->request->getPost('raceName');
        $location = $this->request->getPost('raceLocation');
        $description = $this->request->getPost('raceDescription');
        $date = $this->request->getPost('raceDateTime');

        // Get from session
        $memberID = session()->get('memberID');
        $roleID = session()->get('roleID');

        // call the Model
        $result = $race->add_race($name,$location,$description,$date, $memberID, $roleID);

        return redirect()->back()->with('success', 'Race Added successfully.');
    }

    public function delete_race($id)
    {
        $race = new Race();
        // Check to see if the race is yours?
        if(! $race->get_race($id))
        {
            return redirect()->to(base_url('admin/marathon'))->with('errors', ["Race not Found, Dang hackers"]);
        }

        $race->delete_race($id);

        return redirect()->back()->with('success', 'Race deleted successfully.');

    }

    public function edit_race($id)
    {
        $race = new Race();
        $data['race'] = $race->get_race($id);

        return view('edit_marathon', $data);
    }

    public function update_race($id)
    {
        $race = new Race();

        // Get the form values from the form.
        $name = $this->request->getPost('raceName');
        $location = $this->request->getPost('raceLocation');
        $description = $this->request->getPost('raceDescription');
        $date = $this->request->getPost('raceDateTime');

        // call the Model
        $result = $race->update_race($id,$name,$location,$description,$date);

        return redirect()->to(base_url('admin/marathon'))->with('success', 'Race updated successfully.');

    }
    public function add_marathon()
    {
        return view('add_marathon');
    }

    public function manage_runners()
    {
        return view('manage_runners');
    }

    public function registration()
    {
        return view('registration');
    }
}