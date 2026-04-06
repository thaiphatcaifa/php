<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    //phuong thuc hien thi danh sach nhan vien
    public function index()
    {
        //lay du lieu tu database db2511, bang tbEmployee
        $employees = DB::table('tbEmployee')->get();
           
        //truyen du lieu sang view
        return view('employees.index', ['list' => $employees]);
    }


    public function create()
    {
        return view('employees.create');
    }   

    //phuong thuc xu ly them moi nhan vien vao database
    public function store(Request $request)
    {
        //lay du lieu tu form
        $name = $request->input('name');
        $position = $request->input('position');    
        $salary = $request->input('salary');
        $gender = intval($request->input('gender'));
    
        //them du lieu vao database
        DB::table('tbEmployee')->insert([
            'name' => $name,
            'position' => $position,
            'salary' => $salary,
            'gender' => $gender
        ]);

        //chuyen huong ve trang danh sach nhan vien
        return redirect('/employees');
    }

    //phuong thuc xoa nhan vien theo ma so id
    public function destroy($id)
    {
        DB::table('tbEmployee')->where('id', $id)->delete();
        return redirect('/employees');
    }

    //phuong thuc hien thi thong tin chi tiet cua nhan vien theo ma so id
    public function view($id){
        $employee = DB::table('tbEmployee')->where('id', $id)->first();
        return view('employees.view', ['employee' => $employee, 'edit' => false]);
    }

        //phuong thuc hien thi thong tin chi tiet cua nhan vien theo ma so id de cap nhat
    public function edit($id){
        $employee = DB::table('tbEmployee')->where('id', $id)->first();
        return view('employees.view', ['employee' => $employee, 'edit' => true]);
    }

    //phuong thuc cap nhat thong tin nhan vien theo ma so id
    public function update(Request $request, $id){
        $name = $request->input('name');
        $position = $request->input('position');    
        $salary = $request->input('salary');
        $gender = intval($request->input('gender'));    
        DB::table('tbEmployee')->where('id', $id)->update([
            'name' => $name,
            'position' => $position,
            'salary' => $salary, 
            'gender' => $gender
        ]);
        return redirect('/employees');
    }
}
