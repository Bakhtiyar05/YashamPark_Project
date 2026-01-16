<?php

if(!defined("check")){exit;}

class PostController extends Controller{

    public function index(){



        $post_model=$this->loadModel("Post");
        $category_model=$this->loadModel("Category");
        $user_model=$this->loadModel("User");

        $post_data=$post_model->postData();
        $this->post=$this->arrayToObject($post_data);


        //data
        $data=[
            'post_controller' => true,
            'partners' => $post_model->getPosts(21, 10, false)->data,
        ];



        if (in_array($this->post->id, [17, 18,19,21, 22,23,24])){
            $types=array(
                17 => 8,
                18 => 17,
                19 => 19,
                21 => 15,
                22 => 16,
                23 => 18,
                24 => 13,
            );

            $posts=$post_model->getPosts($types[$this->post->id], LIMIT, true);


            $total=$posts->total;
            $ceil=ceil($total / LIMIT);

            $data['posts']=$posts->data;
            $data['posts_total']=$total;
            $data['pagination_ceil']=$ceil;
        }

        if($this->post->id==20){
            $data['categories']=$category_model->getCategories(20);
        }

        if($this->post->type==8){
            $data['blocks'] = $post_model->getChildPosts(25, $this->post->id)->data;

            $residence_offers=$category_model->postsByCategoryId(7)->data;
            foreach ($residence_offers as $k => $v){
                if($v['parent']!=$this->post->id){
                    unset($v);
                }
            }
            $data['residence_offers'] = $residence_offers;

            $residence_services=$category_model->postsByCategoryId(8)->data;
            foreach ($residence_services as $k => $v){
                if($v['parent']!=$this->post->id){
                    unset($v);
                }
            }

            $data['residence_services'] = $residence_services;


            $residence_nearby=$category_model->postsByCategoryId(9)->data;
            foreach ($residence_nearby as $k => $v){
                if($v['parent']!=$this->post->id){
                    unset($v);
                }
            }

            $data['residence_nearby'] = $residence_nearby;
        }

        if ($this->post->type==25){
            $show_type=!empty($_GET['show_type']) && in_array($_GET['show_type'], ['list', 'plans']) ? $_GET['show_type'] : 'list';



            $data['show_type']=$show_type;

            if($show_type=='plans'){
                $floor_id=!empty($_GET['floor_id']) ? $_GET['floor_id'] : 0;
                $floor_ids=!empty($_GET['floor_ids']) ? $_GET['floor_ids'] : 0;

                $data['floor_data']=$post_model->getPostById($floor_id);
                $data['apartments']=$post_model->getApartmentsByBlock($this->post->id, $floor_ids);


            }else{
                $data['block_and_rooms']=$post_model->getFloorAndRoomsByBlock($this->post->id);
            }


        }


        if (isset($_POST['contact_form'])){
            $this->contact_form();
        }

        $this->data=$this->arrayToObject($data);



        $this->render(array('template/header', $this->post->template, 'template/footer'));
    }


    private function contact_form(){
        if(isset($_POST['contact_form'])){
            extract($_POST, EXTR_SKIP);

            $this->user_info = new stdClass();
            $this->user_info->show_alert=true;
            $this->user_info->type='error';
            $this->user_info->redirect=$this->post->link;
            $this->user_info->message=$this->translate->send_success;;

            $val=$this->validate;

            if(!$val->checkToken($token) || !$val->checkToken($validate, BASE_URL)){
                header('location:'.BASE_URL); exit;
            }

            if(
                isset($_POST['g-recaptcha-response']) &&
                !empty($_POST['g-recaptcha-response']) && $val->validateCaptcha()

            ) {

                /*$mailer=Mailer::getInstance();

                $subject='Contact Form';
                $message="
                   Ad/Soyad: ".implode(' ', $titles)." <br/>
                   Mobil nömrə: ".$meta[1]." <br/>
                   Emai: ".$meta[2]." <br/>
                   Mesaj: ".$content." <br/>
                   Göndərilmə tarixi: ".DATE_TIME." <br/>
               ";

                $to_list=['azer.amirov@sabahlab.edu.az', 'nijat.fataliyev@sabahlab.edu.az', 'smm@integritygroup.az'];

                $send=$mailer->sendMail($to_list, $subject, '', $message, false, $files);*/

                $post_model=$this->loadModel('Post');

                $order=$post_model->contactForm(20);


                $this->user_info->type='success';
            }else{
                $this->user_info->message=$this->translate->v_form;
            }



            return $this->user_info;
        }

    }

}

?>
