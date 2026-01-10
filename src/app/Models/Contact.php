<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
  use HasFactory;

  const GENDER_MALE = 1;
  const GENDER_FEMALE = 2;
  const GENDER_OTHER = 3;
  const GENDER_LABELS = [
    self::GENDER_MALE => '男性',
    self::GENDER_FEMALE => '女性',
    self::GENDER_OTHER => 'その他',
  ];
  public function getGenderLabelAttribute() {
    return self::GENDER_LABELS[$this->gender];
  }

  protected $fillable = [
      'last_name', 'first_name', 'gender', 'email', 'tel',
      'address', 'building', 'category_id', 'detail'
  ];
}
