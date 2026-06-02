<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<section id="bulk">
  <div class="bulk-grid">

    <div class="reveal-right">
      <div class="form-card">
        <div class="form-title">📋 Bulk Order Enquiry</div>
<form action="/edit/{{$data->id}}" method="post">
         @csrf
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Your Name</label>
            <input type="text" name="name" value="{{$data->name}}" class="form-input" placeholder="Principal / Manager">
          </div>
          <div class="form-group">
            <label class="form-label">Phone Number</label>
            <input type="tel"  name="phno" value="{{$data->phno}}"  class="form-input" placeholder="+91 98765 43210">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">School / Institution Name</label>
          <input type="text"  name="schoolname" value="{{$data->schoolname}}" class="form-input" placeholder="e.g. St. Xavier's School, Tiruppur">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Product Type</label>
            <select class="form-select" name="pt" value="{{$data->pt}}" >
              <option>School Uniforms</option>
              <option>Custom T-Shirts</option>
              <option>Sports Kits</option>
              <option>PT Wear</option>
              <option>Multiple Items</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Quantity Required</label>
            <select class="form-select" name="qr" value="{{$data->qr}}" >
              <option>50 – 100 pieces</option>
              <option>100 – 250 pieces</option>
              <option>250 – 500 pieces</option>
              <option>500+ pieces</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Additional Requirements</label>
          <textarea class="form-textarea" name="require" value="{{$data->require}}"  placeholder="Logo printing, sizes, delivery date, customization details..."></textarea>
        </div>
        <button class="form-submit" onclick="submitForm()">🚀 Submit Enquiry</button>

      </div>
    </div>
  </div>
</form>
</body>
</html>
