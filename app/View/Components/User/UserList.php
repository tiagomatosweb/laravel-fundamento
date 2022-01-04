<?php

namespace App\View\Components\User;

use App\Models\User;
use Illuminate\View\Component;

class UserList extends Component
{
    public $users;
    public $type;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($type = 'lista')
    {
        $this->users = User::all();
        $this->type = $type;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.user.user-list');
    }
}
