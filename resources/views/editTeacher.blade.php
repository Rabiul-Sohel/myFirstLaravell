<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>

<body class="">
    <div class="bg-blue-500 text-white">
        <Nav class="container mx-auto flex justify-around py-5 text-white">
            <h2>Edit</h2>
            <a href="/">Back to Home</a>
        </Nav>

    </div>
    <div class="h-[50vh] flex justify-center items-center ">
        <form  method="post"  class="bg-gray-300 flex flex-col gap-2 p-5 rounded-md" enctype="multipart/form-data" action="{{route('update', $singleTeacher->id)}}">
            @csrf
            <div>
                <label for="">Name: </label>
                <input type="text" class="border p-2" placeholder="Input your Name" name="name" value="{{$singleTeacher->name}}">
            </div>
            @error('name')
            <p class="text-red-500 text-sm"> {{$message}} </p>
            @enderror
            <div>
                <label for="">Email: </label>
                <input type="email" class="border p-2" placeholder="Input your Name" name="email" value="{{$singleTeacher->email}}">
            </div>
             @error('email')
            <p class="text-red-500 text-sm"> {{$message}} </p>
            @enderror
            <div>
                <label for="">Description: </label>
                <input type="text" class="border p-2" placeholder="Input your Name" name="description" value="{{$singleTeacher->description}}">
            </div>
             @error('description')
            <p class="text-red-500 text-sm"> {{$message}} </p>
            @enderror
            <div>
                <label for="">Image: </label>
                <input type="file" class="border p-2" placeholder="Input your Name" name="image" value="{{$singleTeacher->image}}" >
            </div>
             @error('image')
            <p class="text-red-500 text-sm"> {{$message}} </p>
            @enderror
            <div class="text-center  inline-block">
                <input type="submit" value="Edit" class="bg-amber-400 py-2 px-4 rounded-md cursor-pointer"/>
            
            
        </form>
    </div>
</body>

</html>