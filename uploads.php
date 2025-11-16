$target_dir = "../uploads/"; // parent folder ke andar uploads
$target_file = $target_dir . basename($_FILES["image"]["name"]);

if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
    echo "File uploaded successfully!";
} else {
    echo "File upload failed!";
}
