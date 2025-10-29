<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\User;
 
class UserController extends Controller
{
    /**
     * Display form.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('index');
    }
       
    /**
     * Display a users via search term.
     *
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $users = [];
        $query = $request->get('query');
     
        if($query){
            $users = User::select("name")
                        ->where('name', 'LIKE', '%'. $query. '%')
                        ->get();
        }
      
        return response()->json($users);
    }

     
}