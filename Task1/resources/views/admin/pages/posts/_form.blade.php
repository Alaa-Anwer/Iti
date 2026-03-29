<x-forms.input
    name="title"
    label="Title"
    :value="$post['title'] ?? ''"
    required
/>

<x-forms.textarea
    name="description"
    label="Description"
    :value="$post['description'] ?? ''"
    required
/>
