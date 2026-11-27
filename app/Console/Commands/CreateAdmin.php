<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
class CreateAdmin extends Command {
 protected $signature='store:create-admin {email?}';protected $description='Buat admin lokal dengan kata sandi yang dimasukkan tersembunyi';
 public function handle():int {
  $email=$this->argument('email') ?: $this->ask('Email admin');
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||User::where('email',$email)->exists()){$this->error('Email tidak valid atau sudah terdaftar.');return self::FAILURE;}
  $name=$this->ask('Nama admin');$password=$this->secret('Kata sandi (minimal 12 karakter)');
  if(strlen((string)$password)<12){$this->error('Kata sandi terlalu pendek.');return self::FAILURE;}
  User::create(['name'=>$name,'email'=>$email,'password'=>Hash::make($password),'role'=>'admin']);$this->info('Admin dibuat.');return self::SUCCESS;
 }
}
