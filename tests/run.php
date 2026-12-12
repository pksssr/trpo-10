<?php
declare(strict_types=1);
require __DIR__.'/../autoload.php';
use App\Repository\ProductRepository;use App\Repository\DeliveryRepository;use App\Service\OrderValidator;
$products=new ProductRepository(__DIR__.'/../data/products.json');if(count($products->all())!==4)throw new RuntimeException('Товары не загружены.');
$deliveries=new DeliveryRepository(__DIR__.'/../data/delivery_methods.json');$validator=new OrderValidator($deliveries);
$cases=json_decode((string)file_get_contents(__DIR__.'/../data/order_cases.json'),true,flags:JSON_THROW_ON_ERROR);foreach($cases as $case){$result=$validator->validate($case['input']);if(($result['errors']===[])!==$case['valid'])throw new RuntimeException('Сценарий '.$case['case'].' не пройден.');echo '[OK] '.$case['case']."\n";}
echo "[OK] Каталог, способы доставки и серверная валидация\n";
