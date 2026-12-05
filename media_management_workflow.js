export const meta = {
  name: 'implement-media-management',
  description: 'Implement drag-and-drop media management in the admin panel',
  phases: [
    { title: 'Create Backend', detail: 'Create controller/route for media uploads' },
    { title: 'Create Frontend', detail: 'Update Blade view with drag-and-drop UI' },
    { title: 'Verify', detail: 'Ensure functionality works as expected' }
  ],
};

async function run() {
  await phase('Create Backend', async () => {
    await agent('Create a MediaController with a store method for handling drag-and-drop file uploads, and define the corresponding route in routes/web.php', { label: 'backend-implementation' });
  });

  await phase('Create Frontend', async () => {
    await agent('Update resources/views/admin/project-edit.blade.php to include a drag-and-drop file upload zone using a lightweight library like Dropzone.js or pure JS, matching the v2 design.', { label: 'frontend-implementation' });
  });

  await phase('Verify', async () => {
    await agent('Test the new media upload functionality to ensure it correctly stores files and updates the database/UI.', { label: 'verification' });
  });
}

run();
