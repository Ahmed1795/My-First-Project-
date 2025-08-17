<?php 
include './inc/conn.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';


?>
<?php include_once './parts/header.php'; ?>

  <div class="container">



   <div class="d-flex flex-column justify-content-center align-items-center vh-50">
    <h1 class="display-4 fw-normal">أربح مع أحمد</h1>
    <p class="lead fw-normal">باقي علي فتح التسجيل</p>
    <h3 id="countDown"></h3>
    <p class="lead fw-normal">للسحب علي ربح نسخة محانية من البرنامج</p>
    <a class="btn btn-outline-secondary" href="#">Coming soon</a>
</div>



  <ul class="list-group list-group-flush">
  <li class="list-group-item">تابع البث علي صفحتي علي الفيس يوك المذكورة اعلاه </li>
  <li class="list-group-item">سأقوم بالبث لمدة ساعة</li>
  <li class="list-group-item">حلال الساعة سيتم فتح صفحة التسجيل</li>
  <li class="list-group-item"> في نهاية البث سيتم اخختيار واحد</li>
  <li class="list-group-item">الرباح سيحصل علي نسخة مجانية من الربنامج</li>
</ul>


<div class="position-relative  text-center ">
    <div class="col-md-5 p-lg-5 mx-auto my-5">

 <form  action="<?php $_SERVER['PHP_SELF'] ?>" method="POST" >
    <h3>الرجاء إدخال معلوماتك</h3>
  <div class="mb-3">
    <label for="firstName" class="form-label">الأسم الأول</label>
    <input type="text"  name="firstName" class="form-control" value="<?php echo $firstName ?>" id="firstName"  >
    <div  class="form-text error"><?php echo $errors['firstNameError'] ?></div>
  </div>

  <div class="mb-3">
    <label for="lastName" class="form-label">الأسم الأخير </label>
    <input type="text"  name="lastName" class="form-control" value="<?php echo $lastName ?>" id="lastName"  >
    <div   class="form-text error"><?php echo $errors['lastNameError'] ?></div>
  </div>
 
  <div class="mb-3">
    <label for="email" class="form-label">البريد الإلكتروني</label>
    <input type="email"  name="email" class="form-control" value="<?php echo $email ?>" id="email"  >
    <div   class="form-text error"><?php echo $errors['emailError'] ?></div>
  </div>
 

  <button type="submit" name="submit" class="btn btn-primary">Submit</button>
</form>
  </div>
  </div>











</div>
<!--
     <form >
        <input type="text"   id="firstName" placeholder="First Name">
        <input type="text"  id="lastName" placeholder="Last Name">
        <input type="text"  id="email" placeholder="Email">
        <input type="submit"  value="send">
    </form>
-->

 <!-- Button trigger modal -->
<div class="d-grid gap-2 col-6 mx-auto my-5">
   <button type="button" id="winner" class="btn btn-primary" >
     اختيار الرابح
</div>
</button>

<!-- Modal -->
<div class="modal fade" id="model" tabindex="-1" aria-labelledby="modelLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <?php foreach($users as $users): ?>
          <h5 class="modal-title" id="modelLabel">الرابح في المسابقة</h5>
          <?php endforeach ?>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <h3 class="display-3 text-center model-title" id="examoleModalLabel"><?php  echo htmlspecialchars($users['firstName']) . ' '. htmlspecialchars($users['lastName']) ?></h3>
      <div class="modal-body">
        
      </div>
    </div>
  </div>
</div>

  <div id="cards" class="row mb-5 pb-5">
     <div class="col-sm-6">
      <div class="card my-2 bg-light">
      <div class="card-body">
        <h5 class="card-title"> </h5>
        <p class="card-text"><?php echo htmlspecialchars($users['email']); ?></p>
      </div>
    </div>
    </div>
  </div>

<?php include_once './parts/footer.php'; ?>