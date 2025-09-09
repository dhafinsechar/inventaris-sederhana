      <div class="modal fade" id="modal-delete-{{ $category->id }}">
        <div class="modal-dialog">
            <form action="/categories/{{ $category->id }}" method="post">
            @csrf
            @method('DELETE')
             <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">apus kategori</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <p>beneran mau di apus?!</p>
                </div>
                    <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">tuttp</button>
                    <button type="sumbit" class="btn btn-outline-danger">ofkors</button>
                </div>
          </div>
            </form>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>