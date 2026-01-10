@extends('layouts.app')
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
  <form class="search-form" action="/search" method="get">
    @csrf
    <input type="text" name="keyword" placeholder="名前やメールアドレスを入力してください">
    <select name="gender">
      <option value="" selected>性別</option>
      <option value="" >全て</option>
      <option value="1" >男性</option>
      <option value="2" >女性</option>
      <option value="3" >その他</option>
    </select>
    <select name="category_id">
      <option value="" selected>お問い合わせの種類</option>
      @foreach($categories as $category)
        <option value="{{$category->id}}">{{$category->content}}</option>
      @endforeach
    </select>
    <input type="date" name="date">
    <button type="submit">検索</button>
    <input type="reset">
  </form>
  <div>
    <div>export</div>
    <div>{{$contacts->links('vendor.pagination.custom-bootstrap-4')}}</div>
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
          <span>
            {{$contact->category->content}}
          </span>
          <span>
            <button class="js-open-modal" type="button" data-id="{{$contact->id}}">詳細</button>
          </span>
        </td>
      </tr>
    @endforeach
  </table>
</div>
@include('_model')
@endsection