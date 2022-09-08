<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Audio extends CI_Controller
{

  /**

   * Index Page for this controller.

   *

   * Maps to the following URL

   * http://example.com/index.php/welcome

   *- or -

   * http://example.com/index.php/welcome/index

   *- or -

   * Since this controller is set as the default controller in

   * config/routes.php, it's displayed at http://example.com/

   * So any other public methods not prefixed with an underscore will

   * map to /index.php/welcome/<method_name>

   * @see https://codeigniter.com/user_guide/general/urls.html

   */

  /*-------------- View-------------------*/

  public function index()

  {

    $this->load->view('audio');
  }

  public function audio_record()
  {



    if (!isset($_POST['audio-filename']) && !isset($_POST['video-filename'])) {

      echo 'Empty file name.';

      return;
    } else {

      if (
        false && isset($_POST['audio-filename']) &&

        strrpos($_POST['audio-    filename'], "RecordRTC-") !== 0
      ) {

        echo 'File name must start with "RecordRTC-"';

        return;
      }
    }

    $fileName = $tempName = $file_idx  = '';

    if (!empty($_FILES['audio-blob'])) {

      $file_idx = 'audio-blob';

      $fileName = $_POST['audio-filename'];

      $tempName = $_FILES[$file_idx]['tmp_name'];
    } else {

      $file_idx = 'video-blob';

      $fileName = $_POST['video-filename'];

      $tempName = $_FILES[$file_idx]['tmp_name'];
    }

    if (empty($fileName) || empty($tempName)) {

      if (empty($tempName)) {

        echo 'Invalid temp_name: ' . $tempName;

        return;
      }

      echo 'Invalid file name: ' . $fileName;

      return;
    }

    $filePath = 'uploads/' . $fileName;

    $allowed = array('webm', 'wav', 'mp4', 'mkv', 'mp3', 'ogg');

    $extension = pathinfo($filePath, PATHINFO_EXTENSION);

    if (!$extension || empty($extension) || !in_array($extension, $allowed)) {

      echo 'Invalid file extension: ' . $extension;

      return;
    }

    if (!move_uploaded_file($tempName, $filePath)) {

      if (!empty($_FILES["file"]["error"])) {

        echo 'Not uploaded because of error #' . $_FILES["file"]["error"];
      } else {

        echo 'Problem saving file: ' . $tempName;
      }

      return;
    } else {







      $data['file'] = $fileName;

      $this->load->model('Home_model');

      $status = $this->Home_model->insert_audio($data);
    }
  }
}
