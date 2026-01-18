<?php
use yii\helpers\Html;
use yii\widgets\LinkPager;
use app\models\CompanyInfo;
?> 


<div class="row">

<div class="col-md-2">
</div>

<div class="col-md-8">
    <p>
      <button class='btn btn-info' onClick="window.print()"><?= Yii::t('app', 'Print') ?></button>`
     <!-- <?= Html::a(Yii::t('app', 'Back'), ['/site'], ['class' => 'btn btn-success']) ?> -->
    </p>

    <div id='div1' class="site-about">
    <center>
    <?php $title = CompanyInfo::find()->select(['*'])->asArray()->one();?>
     <img src=<?php echo $title["path"]?> class="photo"  alt="Cinque Terre" style="width: 125px">
     <?php //Html::img('@web/img/Hospital Logo.png',['width'=>'150'], ['class' => 'img-circle', 'alt'=>'User Image']) ?>  
     <h3><?php
            echo '<br>';
            echo  $title['name'];
            echo '<br><br>';
     ?> </h3>
    </center>
     <br>
     <center><h3>احصائية بالمصابين حسب الحالة الاجتماعية حتى تاريخ <?php echo date("Y/m/d") ; ?></h3></center>
     <br>
     
      <table class="table table-hover ">
      <thead>
       <tr>
        <th>#</th>
        <th><h5>الحالة الاجتماعية</h5></th>
        <th><h5>العدد</h5></th>
       </tr>
      </thead>
       
       <?php 
         $coun=1;
         foreach ($bymarital as $bymarital):
     //    $id = $city->id;
       ?>
       <tbody>
          <tr>
          <td><?=$coun++?></td>
          <td><?= $bymarital['name'] ?></td>
            <td><?= $bymarital['count'] ?></td>

          </tr>
       </tbody>
       <?php endforeach; ?>
       <tr>
           <td></td>
           <!-- <td>المجموع الكلي</td> -->
           <td><?php //echo $sum['sum'] ?></td>
          </tr>
    </table>
    
</div>
</div>

<div class="col-md-2">
</div>

</div>
