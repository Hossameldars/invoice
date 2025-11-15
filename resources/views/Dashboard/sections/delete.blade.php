<form action="{{route('sections.destroy',$section->id)}}" method="post">
  @csrf
  @method('delete')
  <button class="btn-modern btn-delete-v1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; margin-left: 8px;">
                        <path d="M19 7h-.01L19 11c0 5.5-2.5 8-8 8s-8-2.5-8-8V7h-.01C2.99 7 3 7 3 7h2V6c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2v1h2s.01 0 0 0zM9 8v9h2V8H9zm4 0v9h2V8h-2z"/>
                    </svg>
                    حذف
                </button>


</form>
