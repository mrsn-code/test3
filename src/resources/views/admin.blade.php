@extends('layouts.app')
<style>
    svg.w-5.h-5 {
    width: 30px;
    height: 30px;
  }
</style>
@section('nav')
  <form action="/logout" method="post">
    @csrf
    <button class="header__nav-button">logout</button>
  </form>
@endsection
@section('css')
<link rel="stylesheet" href="{{asset('css/admin.css')}}">
@endsection
@section('content')
<div class="admin__content">
  <div class="section__title">
    <h2>Admin</h2>
  </div>
  <form class="search-form">
    @csrf
    <input type="text" placeholder="名前やメールアドレスを入力してください">
    <select name="gender">
      <option value="" selected>性別</option>
    </select>
    <select name="category_id">
      <option value="" selected>お問い合わせの種類</option>
    </select>
    <input type="date">
    <button type="submit">検索</button>
    <input type="reset">
  </form>
  <div>
    <div>export</div>
    <div>{{$contacts->links()}}</div>
  </div>
  <table>
    <tr>
      <th>お名前</th>
      <th>性別</th>
      <th>メールアドレス</th>
      <th>お問い合わせの種類</th>
    </tr>
    @foreach($contacts as $contact)
      <tr>
        <td>
          {{$contact->last_name.$contact->first_name}}
        </td>
        <td>
          {{$contact->gender_label}}
        </td>
        <td>
          {{$contact->email}}
        </td>
        <td>
          {{$contact->category_id}}
        </td>
      </tr>
    @endforeach
  </table>
</div>
@endsection