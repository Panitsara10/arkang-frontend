@extends('main_view')
@section('main_content')
<div class="py-4" style="background-color:#a97a4e;">
    <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
        <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 mb-0 col-white">Shipping Methods</h1>
        </div>
    </div>
</div>
<div class="container py-4">
    <h5>เงื่อนไขในการจัดส่งสินค้า</h5>
    <ul>
        <li>หากสั่งซื้อและชำระเงินภายในเวลา <strong>11:30 น.</strong> ทีมงานจะดำเนินการจัดส่งภายในวันเดียวกัน (ยกเว้นวันหยุดเสาร์-อาทิตย์ และวันหยุดนักขัตฤกษ์)</li>
        <li>การสั่งซื้อและชำระเงินหลังเวลา <strong>11:30 น.</strong> จะจัดส่งในวันทำการถัดไป</li>
        <li>สำหรับวันหยุดเสาร์-อาทิตย์ และวันหยุดนักขัตฤกษ์ จะจัดส่งในวันทำการแรกถัดไป</li>
    </ul>

    <h5 class="mt-4">รูปแบบและค่าบริการจัดส่ง</h5>
    <ul>
        <li>จัดส่งภายในประเทศผ่านบริการ <strong>EMS</strong> ของไปรษณีย์ไทย</li>
        <li>ค่าจัดส่ง <strong>50 บาท</strong></li>
        <li><strong>ฟรีค่าจัดส่ง</strong> เมื่อมียอดสั่งซื้อตั้งแต่ <strong>1,000 บาท</strong> ขึ้นไป</li>
        <li>สำหรับการจัดส่งไปต่างประเทศ กรุณาติดต่อแอดมินเพื่อสอบถามรายละเอียดเพิ่มเติม</li>
    </ul>
</div>
@endsection