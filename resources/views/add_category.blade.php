@include("base.header")
<div class="body-wrapper-inner">
    <div class="container-fluid">
        <form action="/add-category" method="POST">
            <input type="text" placeholder="Category Name" class="form-control" name="name">
            <textarea class="form-control" placeholder="Category Description" name="description"></textarea>
            <button>Add Category</button>
        </form>
    </div>
</div>


@include("base.footer")