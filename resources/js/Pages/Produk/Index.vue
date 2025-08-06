<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { MoreHorizontal } from 'lucide-vue-next';

// Impor komponen Shadcn-vue
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/Components/ui/table';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
} from '@/Components/ui/alert-dialog';
import { Button } from '@/Components/ui/button';

// Props dari controller
defineProps({
    produks: Object,
});

const page = usePage();
const flash = page.props.flash;

// Debug: Log flash message untuk memastikan data diterima
console.log('Flash message:', flash);

// State untuk dialog konfirmasi hapus
const isDeleteDialogOpen = ref(false);
const productToDelete = ref(null);

// Fungsi untuk membuka dialog konfirmasi
function confirmDeletion(produk) {
  productToDelete.value = produk;
  isDeleteDialogOpen.value = true;
}

// Fungsi untuk menjalankan aksi hapus
function deleteProduct() {
  if (productToDelete.value) {
    router.delete(route('produk.destroy', productToDelete.value.id), {
      onSuccess: () => {
        console.log('Produk berhasil dihapus');
        productToDelete.value = null;
        isDeleteDialogOpen.value = false;
      },
      onError: (errors) => {
        console.error('Error menghapus produk:', errors);
      },
      onFinish: () => {
        productToDelete.value = null;
        isDeleteDialogOpen.value = false;
      },
    });
  }
}
</script>

<template>
  <Head title="Manajemen Produk" />

  <AlertDialog :open="isDeleteDialogOpen" @update:open="isDeleteDialogOpen = $event">
    <AlertDialogContent>
      <AlertDialogHeader>
        <AlertDialogTitle>Apakah Anda Yakin?</AlertDialogTitle>
        <AlertDialogDescription>
          Tindakan ini tidak dapat dibatalkan. Ini akan menghapus produk
          "{{ productToDelete?.name }}" secara permanen.
        </AlertDialogDescription>
      </AlertDialogHeader>
      <AlertDialogFooter>
        <AlertDialogCancel>Batal</AlertDialogCancel>
        <AlertDialogAction @click="deleteProduct" class="bg-destructive hover:bg-destructive/90">
          Ya, Hapus
        </AlertDialogAction>
      </AlertDialogFooter>
    </AlertDialogContent>
  </AlertDialog>

  <AuthenticatedLayout>
    <template #header>
      <div class="flex justify-between items-center">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          Manajemen Produk
        </h2>
        <Link :href="route('produk.create')">
          <Button>+ Tambah Produk</Button>
        </Link>
      </div>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
          <Table>
            <TableHeader>
              <TableRow>
                <TableHead class="w-[250px]">Nama</TableHead>
                <TableHead>Deskripsi</TableHead>
                <TableHead class="text-right">Harga</TableHead>
                <TableHead class="text-center w-[50px]">Aksi</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              <TableRow v-for="produk in produks.data" :key="produk.id">
                <TableCell class="font-medium">{{ produk.name }}</TableCell>
                <TableCell>{{ produk.description }}</TableCell>
                <TableCell class="text-right">
                  Rp {{ new Intl.NumberFormat('id-ID').format(produk.price) }}
                </TableCell>
                <TableCell class="text-center">
                  <DropdownMenu>
                    <DropdownMenuTrigger as-child>
                      <Button variant="ghost" class="h-8 w-8 p-0">
                        <span class="sr-only">Buka menu</span>
                        <MoreHorizontal class="h-4 w-4" />
                      </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end">
                      <DropdownMenuLabel>Aksi</DropdownMenuLabel>
                      <Link :href="route('produk.edit', produk.id)">
                        <DropdownMenuItem>Edit</DropdownMenuItem>
                      </Link>
                      <DropdownMenuSeparator />
                      <DropdownMenuItem @click="confirmDeletion(produk)" class="text-red-600">
                        Hapus
                      </DropdownMenuItem>
                    </DropdownMenuContent>
                  </DropdownMenu>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
